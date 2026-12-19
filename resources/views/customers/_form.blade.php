@csrf
<div class="grid grid-cols-1 md:grid-cols-2 gap-3">
 <div>
 <label class="block text-sm font-medium">Nama</label>
 <input type="text" name="name" required maxlength="150"
 value="{{ old('name', $customer->name ?? '') }}"
 class="w-full border-gray-300 rounded">
 </div>
 <div>
 <label class="block text-sm font-medium">Telepon</label>
 <input type="text" name="phone" required maxlength="30"
 value="{{ old('phone', $customer->phone ?? '') }}"
 class="w-full border-gray-300 rounded font-mono">
 @error('phone') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
 </div>
 <div>
 <label class="block text-sm font-medium">Email (opsional)</label>
 <input type="email" name="email" maxlength="150"
 value="{{ old('email', $customer->email ?? '') }}"
 class="w-full border-gray-300 rounded">
 </div>
 <div>
 <label class="block text-sm font-medium">Tipe</label>
 <select name="type" class="w-full border-gray-300 rounded">
 @foreach(\App\Models\Customer::TYPES as $t)
 <option value="{{ $t }}" @selected(old('type', $customer->type ?? 'umum') ===
$t)>
 {{ ucfirst($t) }}
 </option>
 @endforeach
 </select>
 </div>
 <div class="md:col-span-2">
 <label class="block text-sm font-medium">Alamat</label>
 <textarea name="address" rows="2" class="w-full border-gray-300 rounded">{{
old('address', $customer->address ?? '') }}</textarea>
 </div>
 <div class="md:col-span-2">
 <label class="block text-sm font-medium">Catatan</label>
 <textarea name="notes" rows="2" class="w-full border-gray-300 rounded">{{
old('notes', $customer->notes ?? '') }}</textarea>
 </div>
 <div class="flex items-end">
 <label class="inline-flex items-center">
 <input type="checkbox" name="is_active" value="1"
 @checked(old('is_active', $customer->is_active ?? true)) class="rounded">
 <span class="ml-2 text-sm">Aktif</span>
 </label>
 </div>
</div>
