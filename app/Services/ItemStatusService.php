<?php

namespace App\Services;

use App\Models\ItemStatusHistory;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ItemStatusService
{
    /**
     * Label tampilan semua tahap. Kode tahap disimpan apa adanya di DB.
     */
    public const LABELS = [
        'received' => 'Diterima',
        'item_check' => 'Cek Item',
        'washing' => 'Dicuci',
        'drying' => 'Dikeringkan',
        'ironing' => 'Disetrika',
        'finishing' => 'Finishing',
        'packing' => 'Packing',
        'quality_check' => 'QC',
        'ready' => 'Siap Diambil',
    ];

    /**
     * Daftar tahap untuk sebuah item, sesuai kategori layanannya.
     * Fallback: kalau kategori tidak punya production_stages, pakai
     * alur minimal received -> quality_check -> ready.
     */
    public function stagesFor(OrderItem $item): array
    {
        $item->loadMissing('service.category');
        $stages = $item->service?->category?->production_stages;

        if (is_array($stages) && count($stages) > 0) {
            return $stages;
        }

        return ['received', 'quality_check', 'ready'];
    }

    public function stageLabel(string $code): string
    {
        return self::LABELS[$code] ?? $code;
    }

    public function stageLabels(array $codes): array
    {
        return array_map(fn($c) => $this->stageLabel($c), $codes);
    }

    public function nextStage(OrderItem $item): ?string
    {
        $stages = $this->stagesFor($item);
        $idx = array_search($item->status, $stages, true);

        return $idx !== false && isset($stages[$idx + 1]) ? $stages[$idx + 1] : null;
    }

    public function previousStage(OrderItem $item): ?string
    {
        $stages = $this->stagesFor($item);
        $idx = array_search($item->status, $stages, true);

        return $idx !== false && $idx > 0 ? $stages[$idx - 1] : null;
    }

    public function canTransition(OrderItem $item, string $to): bool
    {
        $stages = $this->stagesFor($item);
        $fromIdx = array_search($item->status, $stages, true);
        $toIdx = array_search($to, $stages, true);

        if ($toIdx === false) {
            return false;
        }

        // Item belum pernah disentuh: hanya boleh ke tahap pertama
        if ($fromIdx === false) {
            return $toIdx === 0;
        }

        // Hanya boleh maju 1 tahap atau mundur 1 tahap
        return abs($toIdx - $fromIdx) === 1;
    }

    /**
     * Ubah status item. Ini satu-satunya entry point yang sah.
     * - Menolak transisi tidak valid.
     * - Menulis baris histori.
     * - Rekonsiliasi status order.
     */
    public function transition(
        OrderItem $item,
        string $to,
        ?string $note = null,
        ?int $userId = null
    ): void {
        if (!$this->canTransition($item, $to)) {
            throw ValidationException::withMessages([
                'status' => 'Transisi status tidak valid: '
                    . $this->stageLabel($item->status)
                    . ' → ' . $this->stageLabel($to),
            ]);
        }

        DB::transaction(function () use ($item, $to, $note, $userId) {
            $from = $item->status;
            $item->update(['status' => $to]);

            ItemStatusHistory::create([
                'order_item_id' => $item->id,
                'from_status' => $from,
                'to_status' => $to,
                'note' => $note,
                'changed_by' => $userId ?? auth()->id(),
            ]);

            $order = $item->order()->first();
            if ($order) {
                $this->refreshOrderStatus($order);
            }
        });
    }

    /**
     * Rekonsiliasi status order berdasarkan status semua item.
     * Aturan:
     * - Semua item ready  → order ready
     * - Selain itu        → order in_process (kecuali sudah completed/cancelled)
     */
    public function refreshOrderStatus(Order $order): void
    {
        if (in_array($order->status, [Order::STATUS_COMPLETED, Order::STATUS_CANCELLED], true)) {
            return;
        }

        $statuses = $order->items()->pluck('status')->all();

        if (count($statuses) === 0) {
            return;
        }

        $allReady = count(array_filter(
            $statuses,
            fn($s) => $s === OrderItem::STATUS_READY
        )) === count($statuses);

        $order->update([
            'status' => $allReady ? Order::STATUS_READY : Order::STATUS_IN_PROCESS,
        ]);
    }

    /**
     * Dipakai oleh halaman papan produksi untuk mengelompokkan item.
     * Urutan kolom: seluruh tahap dari semua kategori digabung & diurutkan
     * mengikuti urutan kanonik di LABELS.
     */
    public function stageOrder(): array
    {
        return array_keys(self::LABELS);
    }
}
