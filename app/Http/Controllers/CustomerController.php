<?php

namespace App\Http\Controllers;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class CustomerController extends Controller
{
 public function __construct()
 {
 $role = auth()->user()?->role?->name;
 abort_unless(in_array($role, ['owner', 'admin_cabang', 'kasir'], true), 403);
 }
 public function index(Request $request)
 {
 $customers = Customer::query()
 ->search($request->input('q'))
 ->when($request->input('type'), fn($q, $t) => $q->where('type', $t))
 ->orderBy('name')
 ->paginate(20)
 ->withQueryString();
 return view('customers.index', compact('customers'));
 }
 public function create()
 {
 return view('customers.create');
 }
 public function store(Request $request)
 {
 $data = $this->validated($request);
 Customer::create($data);
 return redirect()->route('customers.index')
 ->with('success', 'Pelanggan ditambahkan.');
 }
 public function edit(Customer $customer)
 {
 return view('customers.edit', compact('customer'));
 }
 public function update(Request $request, Customer $customer)
 {
 $customer->update($this->validated($request, $customer));
 return redirect()->route('customers.index')
 ->with('success', 'Data pelanggan diperbarui.');
 }
 public function destroy(Customer $customer)
 {
 // Belum ada order di pertemuan ini. Nanti di pertemuan 3,
 // sebaiknya dicegah penghapusan jika pelanggan sudah punya order.
 $customer->delete();
 return back()->with('success', 'Pelanggan dihapus.');
 }
 private function validated(Request $request, ?Customer $customer = null): array
 {
 $data = $request->validate([
 'name' => ['required', 'string', 'max:150'],
 'phone' => ['required', 'string', 'max:30',
 Rule::unique('customers', 'phone')->ignore($customer?->id)],
 'email' => ['nullable', 'email', 'max:150'],
 'address' => ['nullable', 'string'],
 'type' => ['required', Rule::in(Customer::TYPES)],
 'notes' => ['nullable', 'string'],
 'is_active' => ['nullable', 'boolean'],
 ]);
 $data['is_active'] = $request->boolean('is_active', true);
 return $data;
 }
}
