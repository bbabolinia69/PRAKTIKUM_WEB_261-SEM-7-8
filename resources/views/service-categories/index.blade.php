@extends('layouts.app')
@section('title', 'Kategori Layanan')
@section('content')
 <div class="max-w-5xl mx-auto">
 <div class="flex justify-between items-center mb-4">
 <h1 class="text-xl font-bold">Kategori Layanan</h1>
 <a href="{{ route('service-categories.create') }}"
 class="bg-blue-600 text-white text-sm px-3 py-2 rounded hover:bg-blue-700">
 + Kategori Baru
 </a>
 </div>
 <div class="bg-white rounded-lg shadow overflow-hidden">
 <table class="min-w-full divide-y divide-gray-200 text-sm">
 <thead class="bg-gray-50">
 <tr>
 <th class="px-4 py-2 text-left">#</th>
 <th class="px-4 py-2 text-left">Nama</th>
 <th class="px-4 py-2 text-left">Deskripsi</th>
 <th class="px-4 py-2 text-right">Urutan</th>
 <th class="px-4 py-2 text-center">Status</th>
 <th class="px-4 py-2 text-right">Aksi</th>
 </tr>
 </thead>
 <tbody>
 @forelse($categories as $category)
 <tr class="border-t">
 <td class="px-4 py-2">{{ $category->id }}</td>
 <td class="px-4 py-2 font-medium">{{ $category->name }}</td>
 <td class="px-4 py-2 text-gray-600">{{ $category->description }}</td>
 <td class="px-4 py-2 text-right">{{ $category->sort_order }}</td>
 <td class="px-4 py-2 text-center">
 @if($category->is_active)
 <span class="text-green-700 text-xs">Aktif</span>
 @else
 <span class="text-red-600 text-xs">Nonaktif</span>
 @endif
 </td>
 <td class="px-4 py-2 text-right space-x-2">
 <a href="{{ route('service-categories.edit', $category) }}"
 class="text-blue-600 text-xs hover:underline">Edit</a>
 <form method="POST" action="{{ route('service-categories.destroy',
$category) }}"
 class="inline" onsubmit="return confirm('Hapus kategori ini?')">
 @csrf @method('DELETE')
 <button class="text-red-600 text-xs hover:underline">Hapus</button>
 </form>
 </td>
 </tr>
 @empty
 <tr><td colspan="6" class="px-4 py-6 text-center text-gray-500">Belum ada
data.</td></tr>
 @endforelse
 </tbody>
 </table>
 </div>
 <div class="mt-4">{{ $categories->links() }}</div>
 </div>
@endsection
