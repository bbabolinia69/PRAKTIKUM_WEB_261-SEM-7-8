<?php

namespace App\Http\Controllers;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class ServiceController extends Controller
{
 public function __construct()
 {
 $this->authorizeMasterData();
 }
 public function index(Request $request)
 {
 $services = Service::with('category')
 ->when($request->input('q'), function ($q, $term) {
 $q->where(function ($q2) use ($term) {
 $q2->where('name', 'like', "%{$term}%")
 ->orWhere('code', 'like', "%{$term}%");
 });
 })
 ->when($request->input('category_id'), fn($q, $id) => $q->where('category_id', $id))
 ->orderBy('category_id')
 ->orderBy('name')
 ->paginate(20)
 ->withQueryString();
 return view('services.index', [
 'services' => $services,
 'categories' => ServiceCategory::orderBy('sort_order')->get(),
 ]);
 }
 public function create()
 {
 return view('services.create', [
 'categories' => ServiceCategory::where('is_active', true)
 ->orderBy('sort_order')->get(),
 ]);
 }
 public function store(Request $request)
 {
 $data = $this->validated($request);
 Service::create($data);
 return redirect()->route('services.index')
 ->with('success', 'Layanan berhasil dibuat.');
 }
 public function edit(Service $service)
 {
 return view('services.edit', [
 'service' => $service,
 'categories' => ServiceCategory::orderBy('sort_order')->get(),
 ]);
 }
 public function update(Request $request, Service $service)
 {
 $data = $this->validated($request, $service);
 $service->update($data);
 return redirect()->route('services.index')
 ->with('success', 'Layanan diperbarui.');
 }
 public function destroy(Service $service)
 {
 // Harga cabang ikut terhapus (cascade), tapi historis order tidak akan terpengaruh
 // karena order menyimpan snapshot.
 $service->delete();
 return back()->with('success', 'Layanan dihapus.');
 }
 private function validated(Request $request, ?Service $service = null): array
 {
 $id = $service?->id;
 return $request->validate([
 'category_id' => ['required', 'exists:service_categories,id'],
 'code' => ['required', 'string', 'max:40',
 Rule::unique('services', 'code')->ignore($id)],
 'name' => ['required', 'string', 'max:150'],
 'unit' => ['required', Rule::in(Service::UNITS)],
 'base_price' => ['required', 'integer', 'min:0'],
 'minimum_quantity' => ['required', 'numeric', 'min:0'],
 'quantity_step' => ['required', 'numeric', 'min:0.001'],
 'estimated_hours' => ['required', 'integer', 'min:1'],
 'is_active' => ['nullable', 'boolean'],
 ]) + ['is_active' => $request->boolean('is_active')];
 }
 private function authorizeMasterData(): void
 {
 $role = auth()->user()->role?->name;
 abort_unless(in_array($role, ['owner', 'admin_cabang'], true), 403);
 }
}