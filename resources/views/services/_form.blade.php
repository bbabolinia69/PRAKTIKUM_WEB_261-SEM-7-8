@csrf
<div class="grid grid-cols-1 md:grid-cols-2 gap-3">
 <div>
 <label class="block text-sm font-medium">Kategori</label>
 <select name="category_id" required class="w-full border-gray-300 rounded">
 <option value="">-- pilih --</option>
 @foreach($categories as $cat)
 <option value="{{ $cat->id }}"
 @selected(old('category_id', $service->category_id ?? null) == $cat->id)>
 {{ $cat->name }}
 </option>
 @endforeach
 </select>
 @error('category_id') <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
@enderror
 </div>
 <div>
 <label class="block text-sm font-medium">Kode</label>
 <input type="text" name="code" required maxlength="40"
 value="{{ old('code', $service->code ?? '') }}"
 class="w-full border-gray-300 rounded font-mono">
 @error('code') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
 </div>
 <div class="md:col-span-2">
 <label class="block text-sm font-medium">Nama</label>
 <input type="text" name="name" required maxlength="150"
 value="{{ old('name', $service->name ?? '') }}"
 class="w-full border-gray-300 rounded">
 @error('name') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
 </div>
 <div>
 <label class="block text-sm font-medium">Satuan</label>
 <select name="unit" required class="w-full border-gray-300 rounded">
 @foreach(\App\Models\Service::UNITS as $u)
 <option value="{{ $u }}" @selected(old('unit', $service->unit ?? '') === $u)>
 {{ $u }}
 </option>
 @endforeach
 </select>
 </div>
 <div>
 <label class="block text-sm font-medium">Harga Pusat (Rp)</label>
 <input type="number" name="base_price" required min="0"
 value="{{ old('base_price', $service->base_price ?? 0) }}"
 class="w-full border-gray-300 rounded">
 </div>
 <div>
 <label class="block text-sm font-medium">Minimum Qty</label>
 <input type="number" step="0.001" name="minimum_quantity" required min="0"
 value="{{ old('minimum_quantity', $service->minimum_quantity ?? 0) }}"
 class="w-full border-gray-300 rounded">
 </div>
 <div>
 <label class="block text-sm font-medium">Qty Step</label>
 <input type="number" step="0.001" name="quantity_step" required min="0.001"
 value="{{ old('quantity_step', $service->quantity_step ?? 1) }}"
 class="w-full border-gray-300 rounded">
 </div>
 <div>
 <label class="block text-sm font-medium">Estimasi (jam)</label>
 <input type="number" name="estimated_hours" required min="1"
 value="{{ old('estimated_hours', $service->estimated_hours ?? 48) }}"
 class="w-full border-gray-300 rounded">
 </div>
 <div class="flex items-end">
 <label class="inline-flex items-center">
 <input type="checkbox" name="is_active" value="1"
 @checked(old('is_active', $service->is_active ?? true))
 class="rounded">
 <span class="ml-2 text-sm">Aktif</span>
 </label>
 </div>
</div>