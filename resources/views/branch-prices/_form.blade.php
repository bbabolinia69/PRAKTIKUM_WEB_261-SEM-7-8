@csrf
<div class="space-y-3">
 <div>
 <label class="block text-sm font-medium">Cabang</label>
 <select name="branch_id" required class="w-full border-gray-300 rounded">
 <option value="">-- pilih --</option>
 @foreach($branches as $b)
 <option value="{{ $b->id }}"
 @selected(old('branch_id', $price->branch_id ?? session('active_branch_id'))
== $b->id)>
 {{ $b->name }}
 </option>
 @endforeach
 </select>
 </div>
 <div>
 <label class="block text-sm font-medium">Layanan</label>
 <select name="service_id" required class="w-full border-gray-300 rounded">
 <option value="">-- pilih --</option>
 @foreach($services as $s)
 <option value="{{ $s->id }}"
 @selected(old('service_id', $price->service_id ?? null) == $s->id)>
 {{ $s->name }} ({{ $s->unit }}) — pusat Rp {{ number_format($s->base_price, 0, ',',
'.') }}
 </option>
 @endforeach
 </select>
 </div>
 <div>
 <label class="block text-sm font-medium">Harga Cabang (Rp)</label>
 <input type="number" name="price" required min="0"
 value="{{ old('price', $price->price ?? 0) }}"
 class="w-full border-gray-300 rounded">
 </div>
 <div class="grid grid-cols-2 gap-3">
 <div>
 <label class="block text-sm font-medium">Berlaku Mulai</label>
 <input type="datetime-local" name="effective_from" required
 value="{{ old('effective_from', isset($price) ? $price->effective_from->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')) }}"
 class="w-full border-gray-300 rounded">
 </div>
 <div>
 <label class="block text-sm font-medium">Berlaku Sampai (opsional)</label>
 <input type="datetime-local" name="effective_until"
 value="{{ old('effective_until', isset($price) && $price->effective_until ? $price->effective_until->format('Y-m-d\TH:i') : '') }}"
 class="w-full border-gray-300 rounded">
 </div>
 </div>
</div>
