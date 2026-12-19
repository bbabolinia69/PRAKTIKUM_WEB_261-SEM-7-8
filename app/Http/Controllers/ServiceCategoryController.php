<?php
namespace App\Http\Controllers;
use App\Models\ServiceCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class ServiceCategoryController extends Controller
{
 public function __construct()
 {
 $this->authorizeMasterData();
 }
 public function index()
 {
 $categories = ServiceCategory::orderBy('sort_order')
 ->orderBy('name')
 ->paginate(15);
 return view('service-categories.index', compact('categories'));
 }
 public function create()
 {
 return view('service-categories.create');
 }
 public function store(Request $request)
 {
 $data = $request->validate([
 'name' => ['required', 'string', 'max:100', 'unique:service_categories,name'],
 'description' => ['nullable', 'string'],
 'sort_order' => ['nullable', 'integer', 'min:0'],
 'is_active' => ['nullable', 'boolean'],
 ]);
 ServiceCategory::create([
 'name' => $data['name'],
 'description' => $data['description'] ?? null,
 'sort_order' => $data['sort_order'] ?? 0,
 'is_active' => $request->boolean('is_active', true),
 ]);
 return redirect()->route('service-categories.index')
 ->with('success', 'Kategori layanan berhasil dibuat.');
 }
 public function edit(ServiceCategory $serviceCategory)
 {
 return view('service-categories.edit', ['category' => $serviceCategory]);
 }
 public function update(Request $request, ServiceCategory $serviceCategory)
 {
 $data = $request->validate([
 'name' => ['required', 'string', 'max:100',
 Rule::unique('service_categories', 'name')->ignore($serviceCategory->id)],
 'description' => ['nullable', 'string'],
 'sort_order' => ['nullable', 'integer', 'min:0'],
 'is_active' => ['nullable', 'boolean'],
 ]);
 $serviceCategory->update([
 'name' => $data['name'],
 'description' => $data['description'] ?? null,
 'sort_order' => $data['sort_order'] ?? 0,
 'is_active' => $request->boolean('is_active'),
 ]);
 return redirect()->route('service-categories.index')
 ->with('success', 'Kategori layanan diperbarui.');
 }
 public function destroy(ServiceCategory $serviceCategory)
 {
 if ($serviceCategory->services()->exists()) {
 return back()->with('error', 'Kategori masih dipakai oleh layanan. Nonaktifkan
saja.');
 }
 $serviceCategory->delete();
 return back()->with('success', 'Kategori layanan dihapus.');
 }
 private function authorizeMasterData(): void
 {
 $role = auth()->user()->role?->name;
 abort_unless(in_array($role, ['owner', 'admin_cabang'], true), 403,
 'Hanya owner/admin cabang yang boleh mengubah master data.');
 }
}
