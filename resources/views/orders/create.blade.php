@extends('layouts.app')
@section('title', 'Buat Order Baru')
@section('content')
 <div class="max-w-5xl mx-auto bg-white p-6 rounded shadow"
 x-data="orderForm({{ $servicesJson }})">
 <h1 class="text-xl font-bold mb-1">Buat Order Baru</h1>
 <p class="text-sm text-gray-600 mb-4">
 Cabang aktif: <strong>{{ $activeBranch->name }}</strong>
 </p>
 <form method="POST" action="{{ route('orders.store') }}">
 @csrf
 <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-6">
 <div>
 <label class="block text-sm font-medium">Pelanggan</label>
 <select name="customer_id" required class="w-full border-gray-300 rounded">
 <option value="">-- pilih pelanggan --</option>
 @foreach($customers as $c)
 <option value="{{ $c->id }}" @selected(old('customer_id') == $c->id)>
 {{ $c->name }} — {{ $c->phone }}
 </option>
 @endforeach
 </select>
 @error('customer_id') <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
@enderror
 <p class="text-xs text-gray-500 mt-1">
 Pelanggan baru? <a href="{{ route('customers.create') }}" target="_blank"
class="text-blue-600 underline">Tambah di sini</a>.
 </p>
 </div>
 <div>
 <label class="block text-sm font-medium">Estimasi Selesai</label>
 <input type="datetime-local" name="estimated_completion_at"
 value="{{ old('estimated_completion_at', $defaultEstimate) }}"
 class="w-full border-gray-300 rounded">
 @error('estimated_completion_at') <p class="text-red-600 text-xs mt-1">{{
$message }}</p> @enderror
 </div>
 <div class="md:col-span-2">
 <label class="block text-sm font-medium">Catatan Order (opsional)</label>
 <textarea name="notes" rows="2"
 class="w-full border-gray-300 rounded"
 placeholder="Contoh: pisahkan pakaian putih">{{ old('notes') }}</textarea>
 </div>
 </div>
 <h2 class="font-semibold mb-2">Item</h2>
 <div class="overflow-x-auto border rounded">
 <table class="min-w-full text-sm">
 <thead class="bg-gray-50">
 <tr>
 <th class="px-2 py-2 text-left w-72">Layanan</th>
 <th class="px-2 py-2 text-right w-24">Qty</th>
 <th class="px-2 py-2 text-left">Catatan Item</th>
 <th class="px-2 py-2 text-right w-28">Harga</th>
 <th class="px-2 py-2 text-right w-32">Subtotal</th>
 <th class="w-16"></th>
 </tr>
 </thead>
 <tbody>
 <template x-for="(item, idx) in items" :key="item.uid">
    <tr class="border-t align-top">
 <td class="px-2 py-2">
 <select x-model.number="item.service_id"
 @change="updateLine(item)"
 class="w-full border-gray-300 rounded">
 <option value="">-- pilih layanan --</option>
 <template x-for="s in services" :key="s.id">
 <option :value="s.id"
 x-text="s.name + ' (' + s.unit + ') — ' + formatRupiah(s.price) + '/' +
s.unit">
 </option>
 </template>
 </select>
 <p class="text-xs text-gray-500 mt-1"
 x-show="selectedService(item)"
 x-text="minInfo(selectedService(item))"></p>
 </td>
 <td class="px-2 py-2">
 <input type="number" step="0.001" min="0"
 x-model.number="item.quantity"
 @input="updateLine(item)"
 class="w-full border-gray-300 rounded text-right">
 <p class="text-xs text-gray-500 mt-1 text-right"
 x-text="selectedService(item)?.unit ?? ''"></p>
 </td>
 <td class="px-2 py-2">
 <input type="text" x-model="item.item_notes" maxlength="500"
 class="w-full border-gray-300 rounded"
 placeholder="Opsional">
 </td>
 <td class="px-2 py-2 text-right">
 <span x-text="formatRupiah(item.unit_price)"></span>
 </td>
 <td class="px-2 py-2 text-right font-medium">
 <span x-text="formatRupiah(item.subtotal)"></span>
 </td>
 <td class="px-2 py-2 text-center">
 <button type="button" @click="removeItem(idx)"
 :disabled="items.length === 1"
 class="text-red-600 disabled:text-gray-300">
 ✕
 </button>
 </td>
 </tr>

 </template>
 </tbody>
 </table>
 </div>
 <div class="mt-3 flex justify-between items-center">
 <button type="button" @click="addItem()"
 class="text-sm px-3 py-1 border rounded hover:bg-gray-50">
 + Tambah Item
 </button>
 <div class="text-right">
 <div class="text-sm text-gray-600">Total</div>
 <div class="text-2xl font-bold" x-text="formatRupiah(grandTotal)"></div>
 </div>
 </div>
 {{-- Hidden inputs: HARGA TIDAK DIKIRIM. Server hitung sendiri. --}}
 <template x-for="(item, idx) in items" :key="'hidden-' + item.uid">
 <div>
 <input type="hidden" :name="`items[${idx}][service_id]`"
:value="item.service_id">
 <input type="hidden" :name="`items[${idx}][quantity]`"
:value="item.quantity">
 <input type="hidden" :name="`items[${idx}][item_notes]`"
:value="item.item_notes">
 </div>
 </template>
 @error('items') <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
@enderror
 <div class="mt-6 flex gap-2">
 <button class="bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue700">
 Simpan Order
 </button>
 <a href="{{ route('orders.index') }}"
 class="px-4 py-2 rounded text-sm border">Batal</a>
 </div>
 </form>
 </div>
 <script>
 function orderForm(services) {
    return {
 services: services,
 nextUid: 2,
 items: [{
 uid: 1,
 service_id: '',
 quantity: 1,
 item_notes: '',
 unit_price: 0,
 subtotal: 0,
 }],
 get grandTotal() {
 return this.items.reduce((sum, i) => sum + (Number(i.subtotal) || 0), 0);
 },
 selectedService(item) {
 return this.services.find(s => Number(s.id) === Number(item.service_id)) || null;
 },
 minInfo(s) {
 if (!s) return '';
 const min = this.trimNum(s.minimum_quantity);
 const step = this.trimNum(s.quantity_step);
 return `Min ${min} ${s.unit} · step ${step}`;
 },
 trimNum(v) {
 return String(v).replace(/\.?0+$/, '');
 },
 addItem() {
 this.items.push({
 uid: this.nextUid++,
 service_id: '',
 quantity: 1,
 item_notes: '',
 unit_price: 0,
 subtotal: 0,
 });
 },
 removeItem(index) {
 if (this.items.length === 1) return;
 this.items.splice(index, 1);
 },
 updateLine(item) {
 const s = this.selectedService(item);
 if (!s) {
 item.unit_price = 0;
 item.subtotal = 0;
 return;
 }
 // Tampilan saja. Server akan menghitung ulang.
 item.unit_price = Number(s.price) || 0;
 const qty = Number(item.quantity) || 0;
 item.subtotal = Math.round(item.unit_price * qty);
 },
 formatRupiah(v) {
 const n = Number(v) || 0;
 return 'Rp ' + n.toLocaleString('id-ID');
 },
 };
 }
 </script>
@endsection