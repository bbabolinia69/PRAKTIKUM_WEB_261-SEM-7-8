<?php

namespace App\Http\Controllers;
use App\Models\Branch;
use App\Models\BranchServicePrice;
use App\Models\Service;
use App\Services\BranchContext;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
class BranchPriceController extends Controller
{
 public function __construct(private BranchContext $branchContext)
 {
 $this->authorizeMasterData();
 }
 public function index(Request $request)
 {
 $branchId = $request->input('branch_id', session('active_branch_id'));
 $this->ensureBranchAccess((int) $branchId);
 $prices = BranchServicePrice::with(['branch', 'service'])
 ->when($branchId, fn($q, $id) => $q->where('branch_id', $id))
 ->orderByDesc('effective_from')
 ->paginate(20)
 ->withQueryString();
 return view('branch-prices.index', [
 'prices' => $prices,
 'branches' => $this->availableBranches(),
 'selectedBranchId' => $branchId,
 ]);
 }
 public function create()
 {
 return view('branch-prices.create', [
 'branches' => $this->availableBranches(true),
 'services' => Service::where('is_active', true)->orderBy('name')->get(),
 ]);
 }
 public function store(Request $request)
 {
 $data = $this->validated($request);
 $this->ensureBranchAccess((int) $data['branch_id']);
 BranchServicePrice::create($data);
 return redirect()->route('branch-prices.index',
 ['branch_id' => $data['branch_id']])
 ->with('success', 'Harga cabang berhasil dibuat.');
 }
 public function edit(BranchServicePrice $branchPrice)
 {
 $this->ensureBranchAccess($branchPrice->branch_id);
 return view('branch-prices.edit', [
 'price' => $branchPrice,
 'branches' => $this->availableBranches(),
 'services' => Service::orderBy('name')->get(),
 ]);
 }
 public function update(Request $request, BranchServicePrice $branchPrice)
 {
 $data = $this->validated($request, $branchPrice);
 $this->ensureBranchAccess((int) $data['branch_id']);
 $branchPrice->update($data);
 return redirect()->route('branch-prices.index',
 ['branch_id' => $data['branch_id']])
 ->with('success', 'Harga cabang diperbarui.');
 }
 public function destroy(BranchServicePrice $branchPrice)
 {
 $this->ensureBranchAccess($branchPrice->branch_id);
 $branchId = $branchPrice->branch_id;
 $branchPrice->delete();
 return redirect()->route('branch-prices.index', ['branch_id' => $branchId])
 ->with('success', 'Harga cabang dihapus. Harga pusat akan dipakai.');
 }
 private function validated(Request $request, ?BranchServicePrice $price = null): array
 {
 $data = $request->validate([
 'branch_id' => ['required', 'exists:branches,id'],
 'service_id' => ['required', 'exists:services,id'],
 'price' => ['required', 'integer', 'min:0'],
 'effective_from' => ['required', 'date'],
 'effective_until' => ['nullable', 'date', 'after_or_equal:effective_from'],
 ]);
 // Tolak tumpang tindih tanggal bila ada harga lain dengan cabang+layanan yangsama
 $overlap = BranchServicePrice::query()
 ->where('branch_id', $data['branch_id'])
 ->where('service_id', $data['service_id'])
 ->when($price, fn($q) => $q->where('id', '<>', $price->id))
 ->where(function ($q) use ($data) {
 $q->where(function ($q2) use ($data) {
 $q2->where('effective_from', '<=', $data['effective_from'])
 ->where(function ($q3) use ($data) {
 $q3->whereNull('effective_until')
 ->orWhere('effective_until', '>=', $data['effective_from']);
 });
 })->orWhere(function ($q2) use ($data) {
    if (!empty($data['effective_until'])) {
 $q2->where('effective_from', '<=', $data['effective_until'])
 ->where(function ($q3) use ($data) {
 $q3->whereNull('effective_until')
 ->orWhere('effective_until', '>=', $data['effective_until']);
 });
 }
 });
 })
 ->exists();
 if ($overlap) {
 throw ValidationException::withMessages([
 'effective_from' => 'Sudah ada harga cabang yang berlaku pada rentang tanggal tersebut.',
 ]);
 }
 return $data;
 }
 private function availableBranches(bool $activeOnly = false)
 {
 $query = Branch::query()->orderBy('name');
 if ($activeOnly) {
 $query->where('is_active', true);
 }
 if (! auth()->user()->isOwner()) {
 $query->whereIn('id', auth()->user()->branches()->pluck('branches.id'));
 }
 return $query->get();
 }
 private function ensureBranchAccess(int $branchId): void
 {
 abort_unless($branchId > 0 && $this->branchContext->userCanAccess($branchId), 403);
 }
 private function authorizeMasterData(): void
 {
 $role = auth()->user()->role?->name;
 abort_unless(in_array($role, ['owner', 'admin_cabang'], true), 403);
 }
}
