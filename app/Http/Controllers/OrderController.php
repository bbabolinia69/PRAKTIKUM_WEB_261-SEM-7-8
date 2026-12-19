<?php
namespace App\Http\Controllers;
use App\Http\Requests\StoreOrderRequest;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Service;
use App\Services\BranchContext;
use App\Services\OrderNumberGenerator;
use App\Services\PricingService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
class OrderController extends Controller
{
 public function __construct(
 private BranchContext $branchContext,
 private PricingService $pricing,
 private OrderNumberGenerator $numberGenerator,
 ) {}
 public function index(Request $request)
 {
 $query = Order::with(['customer'])
 ->when($this->branchContext->id(), fn($q, $id) => $q->where('branch_id', $id));
 // Owner bisa filter cabang; admin/kasir terkunci ke cabang aktif
 if (auth()->user()->isOwner() && $request->filled('branch_id')) {
 $query->where('branch_id', $request->input('branch_id'));
 }
 $query->when($request->input('q'), function ($q, $term) {
 $q->where(function ($q2) use ($term) {
 $q2->where('order_number', 'like', "%{$term}%")
 ->orWhereHas('customer', function ($q3) use ($term) {
 $q3->where('name', 'like', "%{$term}%")
 ->orWhere('phone', 'like', "%{$term}%");
 });
 });
 });
 $query->when($request->input('status'), fn($q, $s) => $q->where('status', $s));
 if ($request->filled('from')) {
 $query->whereDate('received_at', '>=', $request->input('from'));
 }
 if ($request->filled('to')) {
 $query->whereDate('received_at', '<=', $request->input('to'));
 }
 $orders = $query->orderByDesc('received_at')
 ->paginate(20)
 ->withQueryString();
 return view('orders.index', [
 'orders' => $orders,
 'statusLabels' => Order::statusLabels(),
 ]);
 }
 public function create()
 {
 $branchId = $this->branchContext->id();
 if (!$branchId) {
 abort(400, 'Cabang aktif tidak ditemukan.');
 }
 $services = Service::with('category')
 ->where('is_active', true)
 ->whereHas('category', fn($q) => $q->where('is_active', true))
 ->orderBy('name')
 ->get()
 ->map(fn($s) => [
 'id' => $s->id,
 'code' => $s->code,
 'name' => $s->name,
 'unit' => $s->unit,
 'category' => $s->category->name,
 'minimum_quantity' => (float) $s->minimum_quantity,
 'quantity_step' => (float) $s->quantity_step,
 'estimated_hours' => $s->estimated_hours,
 'price' => $this->pricing->priceFor($branchId, $s->id),
 ]);
 return view('orders.create', [
 'customers' => Customer::where('is_active', true)->orderBy('name')->get(),
 'servicesJson' => $services->toJson(),
 'defaultEstimate' => now()->addHours(48)->format('Y-m-d\TH:i'),
 'activeBranch' => $this->branchContext->branch(),
 ]);
 }
 public function store(StoreOrderRequest $request)
 {
 $branchId = $this->branchContext->id();
 if (!$branchId) {
 abort(400, 'Cabang aktif tidak ditemukan.');
 }
 // Pastikan customer milik data yang valid
 $customer = Customer::where('is_active', true)->findOrFail($request->integer('customer_id'));
 $order = DB::transaction(function () use ($request, $branchId, $customer) {
 // 1) Generate nomor nota di dalam transaksi
 $orderNumber = $this->numberGenerator->generate($branchId);
 // 2) Muat semua service yang dipakai (sekaligus validasi aktif)
 $serviceIds = collect($request->input('items'))->pluck('service_id')->unique()->values();
 $services = Service::whereIn('id', $serviceIds)->get()->keyBy('id');
 // 3) Validasi + hitung harga di server (jangan percaya browser)
 $subtotal = 0;
 $maxHours = 0;
 $preparedItems = [];
 foreach ($request->input('items') as $index => $row) {
 $service = $services->get((int) $row['service_id']);
 if (!$service) {
 abort(422, 'Layanan tidak ditemukan pada item #' . ($index + 1));
 }
 if (!$service->is_active) {
 abort(422, 'Layanan "' . $service->name . '" sudah tidak aktif.');
 }
 $qty = (float) $row['quantity'];
 // Validasi minimum
 if ($qty + 1e-9 < (float) $service->minimum_quantity) {
 abort(422, sprintf(
 'Minimum %s untuk "%s" adalah %s %s.',
 $service->name,
 $service->name,
 rtrim(rtrim(number_format($service->minimum_quantity, 3, '.', ''), '0'), '.'),
 $service->unit
 ));
 }
 // Validasi step (dalam mili untuk menghindari floating point)
 $qtyMil = (int) round($qty * 1000);
 $stepMil = (int) round((float) $service->quantity_step * 1000);
 if ($stepMil > 0 && $qtyMil % $stepMil !== 0) {
    abort(422, sprintf(
 'Jumlah "%s" harus kelipatan %s %s.',
 $service->name,
 rtrim(rtrim(number_format($service->quantity_step, 3, '.', ''), '0'), '.'),
 $service->unit
 ));
 }
 $unitPrice = $this->pricing->priceFor($branchId, $service->id);
 // Subtotal dibulatkan ke rupiah terdekat
 $lineSubtotal = (int) round($unitPrice * $qty);
 $subtotal += $lineSubtotal;
 $maxHours = max($maxHours, (int) $service->estimated_hours);
 $preparedItems[] = [
 'service_id' => $service->id,
 'service_name_snapshot' => $service->name,
 'unit_snapshot' => $service->unit,
 'quantity' => $qty,
 'unit_price' => $unitPrice,
 'discount_amount' => 0,
 'additional_fee' => 0,
 'subtotal' => $lineSubtotal,
 'status' => OrderItem::STATUS_RECEIVED ?? 'received',
 'item_notes' => $row['item_notes'] ?? null,
 ];
 }
 $estimated = $request->filled('estimated_completion_at')
 ? Carbon::parse($request->input('estimated_completion_at'))
 : now()->addHours($maxHours ?: 48);
 $order = Order::create([
 'branch_id' => $branchId,
 'customer_id' => $customer->id,
 'order_number' => $orderNumber,
 'received_at' => now(),
 'estimated_completion_at' => $estimated,
 'status' => Order::STATUS_RECEIVED,
 'payment_status' => Order::PAYMENT_UNPAID,
 'subtotal' => $subtotal,
 'discount_amount' => 0,
 'additional_fee' => 0,
 'tax_amount' => 0,
 'total_amount' => $subtotal,
 'notes' => $request->input('notes'),
 'created_by' => auth()->id(),
 ]);
 foreach ($preparedItems as $item) {
 $order->items()->create($item);
 }
 return $order;
 });
 return redirect()->route('orders.show', $order)
 ->with('success', 'Order ' . $order->order_number . ' berhasil dibuat.');
 }
 public function show(Order $order)
 {
 $this->guardOrderAccess($order);
 $order->load(['customer', 'items', 'createdBy', 'branch']);
 return view('orders.show', compact('order'));
 }
 public function print(Order $order)
 {
 $this->guardOrderAccess($order);
 $order->load(['customer', 'items', 'branch']);
 return view('orders.print', compact('order'));
 }
 private function guardOrderAccess(Order $order): void
 {
 if (!$this->branchContext->userCanAccess($order->branch_id)) {
 abort(403, 'Anda tidak memiliki akses ke order ini.');
 }
 }
}