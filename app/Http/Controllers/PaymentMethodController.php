<?php

namespace App\Http\Controllers;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class PaymentMethodController extends Controller
{
 public function __construct()
 {
 $this->authorizeMasterData();
 }
 public function index()
 {
 $methods = PaymentMethod::orderBy('sort_order')->orderBy('name')->paginate(20);
 return view('payment-methods.index', compact('methods'));
 }
 public function create()
 {
 return view('payment-methods.create');
 }
 public function store(Request $request)
 {
 PaymentMethod::create($this->validated($request));
 return redirect()->route('payment-methods.index')
 ->with('success', 'Metode pembayaran dibuat.');
 }
 public function edit(PaymentMethod $paymentMethod)
 {
 return view('payment-methods.edit', ['method' => $paymentMethod]);
 }
 public function update(Request $request, PaymentMethod $paymentMethod)
 {
 $paymentMethod->update($this->validated($request, $paymentMethod));
 return redirect()->route('payment-methods.index')
 ->with('success', 'Metode pembayaran diperbarui.');
 }
 public function destroy(PaymentMethod $paymentMethod)
 {
 $paymentMethod->delete();
 return back()->with('success', 'Metode pembayaran dihapus.');
 }
 private function validated(Request $request, ?PaymentMethod $method = null): array
 {
 $id = $method?->id;
 return $request->validate([
 'code' => ['required', 'string', 'max:30',
 Rule::unique('payment_methods', 'code')->ignore($id)],
 'name' => ['required', 'string', 'max:80'],
 'type' => ['required', Rule::in(PaymentMethod::TYPES)],
 'sort_order' => ['nullable', 'integer', 'min:0'],
 'is_active' => ['nullable', 'boolean'],
 ]) + ['is_active' => $request->boolean('is_active')];
 }
 private function authorizeMasterData(): void
 {
 $role = auth()->user()->role?->name;
 abort_unless(in_array($role, ['owner', 'admin_cabang'], true), 403);
 }
}