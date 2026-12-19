@csrf
<div class="space-y-3">
 <div>
 <label class="block text-sm font-medium">Nama</label>
 <input type="text" name="name" required maxlength="100"
 value="{{ old('name', $category->name ?? '') }}"
 class="w-full border-gray-300 rounded">
 @error('name') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
 </div>
 <div>
 <label class="block text-sm font-medium">Deskripsi</label>
 <textarea name="description" rows="2"
 class="w-full border-gray-300 rounded">{{ old('description', $category->description ?? '') }}</textarea>
 </div>
 <div class="grid grid-cols-2 gap-3">
 <div>
 <label class="block text-sm font-medium">Urutan</label>
 <input type="number" name="sort_order" min="0"
 value="{{ old('sort_order', $category->sort_order ?? 0) }}"
 class="w-full border-gray-300 rounded">
 </div>
 <div class="flex items-end">
 <label class="inline-flex items-center">
 <input type="checkbox" name="is_active" value="1"
 @checked(old('is_active', $category->is_active ?? true))
 class="rounded">
 <span class="ml-2 text-sm">Aktif</span>
 </label>
 </div>
 </div>
</div>