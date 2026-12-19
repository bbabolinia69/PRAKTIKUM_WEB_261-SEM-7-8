<?php

namespace App\Http\Controllers;

use App\Models\ItemStatusHistory;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\BranchContext;
use App\Services\ItemStatusService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ProductionController extends Controller
{
    public function __construct(
        private BranchContext $branchContext,
        private ItemStatusService $statusService,
    ) {}

    /**
     * Papan produksi (kanban per tahap) untuk cabang aktif.
     */
    public function index(Request $request)
    {
        $branchId = $this->branchContext->id();
        abort_unless($branchId, 400, 'Cabang aktif tidak ditemukan.');

        // Ambil order aktif cabang ini, dengan item & kategorinya
        $orders = Order::with(['customer', 'items.service.category'])
            ->where('branch_id', $branchId)
            ->whereNotIn('status', [Order::STATUS_COMPLETED, Order::STATUS_CANCELLED])
            ->when($request->input('q'), function ($q, $term) {
                $q->where(function ($q2) use ($term) {
                    $q2->where('order_number', 'like', "%{$term}%")
                       ->orWhereHas('customer', function ($q3) use ($term) {
                           $q3->where('name', 'like', "%{$term}%")
                              ->orWhere('phone', 'like', "%{$term}%");
                       });
                });
            })
            ->orderBy('estimated_completion_at')
            ->orderBy('received_at')
            ->get();

        // Susun board: [status => [ ['order'=>..., 'item'=>...], ... ]]
        $board = [];
        foreach ($this->statusService->stageOrder() as $stage) {
            $board[$stage] = [];
        }

        foreach ($orders as $order) {
            foreach ($order->items as $item) {
                if (!isset($board[$item->status])) {
                    $board[$item->status] = [];
                }
                $board[$item->status][] = ['order' => $order, 'item' => $item];
            }
        }

        return view('production.index', [
            'board' => $board,
            'stageLabels' => ItemStatusService::LABELS,
            'activeBranch' => $this->branchContext->branch(),
        ]);
    }

    /**
     * Detail satu order: timeline status per item + tombol advance/regress.
     */
    public function show(Order $order)
    {
        $this->guardOrderAccess($order);

        $order->load(['customer', 'items.service.category']);

        $histories = ItemStatusHistory::whereIn('order_item_id', $order->items->pluck('id'))
            ->with('changedBy')
            ->orderBy('created_at')
            ->get()
            ->groupBy('order_item_id');

        $itemStages = [];
        $itemNext = [];
        $itemPrev = [];
        foreach ($order->items as $item) {
            $itemStages[$item->id] = $this->statusService->stagesFor($item);
            $itemNext[$item->id]   = $this->statusService->nextStage($item);
            $itemPrev[$item->id]   = $this->statusService->previousStage($item);
        }

        return view('production.show', [
            'order' => $order,
            'histories' => $histories,
            'itemStages' => $itemStages,
            'itemNext' => $itemNext,
            'itemPrev' => $itemPrev,
            'stageLabels' => ItemStatusService::LABELS,
        ]);
    }

    public function advance(Request $request, Order $order, OrderItem $item)
    {
        $this->guardOrderAccess($order);
        $this->authorizeProductionAction();
        abort_unless($item->order_id === $order->id, 404);

        $next = $this->statusService->nextStage($item);
        if (!$next) {
            return back()->with('error', 'Item sudah di tahap akhir.');
        }

        $note = $request->validate(['note' => ['nullable', 'string', 'max:500']])['note'] ?? null;

        try {
            $this->statusService->transition($item, $next, $note);
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors());
        }

        return back()->with('success', 'Status item dipindah ke '
            . $this->statusService->stageLabel($next) . '.');
    }

    public function regress(Request $request, Order $order, OrderItem $item)
    {
        $this->guardOrderAccess($order);
        $this->authorizeProductionAction();
        abort_unless($item->order_id === $order->id, 404);

        $data = $request->validate([
            'note' => ['required', 'string', 'max:500'],
        ], [
            'note.required' => 'Catatan wajib saat memundurkan status.',
        ]);

        $prev = $this->statusService->previousStage($item);
        if (!$prev) {
            return back()->with('error', 'Item sudah di tahap awal.');
        }

        try {
            $this->statusService->transition($item, $prev, $data['note']);
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors());
        }

        return back()->with('success', 'Status item dimundurkan ke '
            . $this->statusService->stageLabel($prev) . '.');
    }

    public function handover(Order $order)
    {
        $this->guardOrderAccess($order);
        $this->authorizeProductionAction();

        if ($order->status !== Order::STATUS_READY) {
            return back()->with('error', 'Order belum siap diambil.');
        }

        // Verifikasi pembayaran ditambahkan di Pertemuan 5.
        $order->update([
            'status' => Order::STATUS_COMPLETED,
            'completed_at' => now(),
            'picked_up_at' => now(),
        ]);

        return redirect()->route('orders.show', $order)
            ->with('success', 'Order telah diserahkan ke pelanggan.');
    }

    private function guardOrderAccess(Order $order): void
    {
        if (!$this->branchContext->userCanAccess($order->branch_id)) {
            abort(403, 'Anda tidak memiliki akses ke order ini.');
        }
    }

    private function authorizeProductionAction(): void
    {
        $role = auth()->user()->role?->name;
        abort_unless(
            in_array($role, ['owner', 'admin_cabang', 'kasir', 'operator'], true),
            403,
            'Anda tidak berwenang mengubah status produksi.'
        );
    }
}
