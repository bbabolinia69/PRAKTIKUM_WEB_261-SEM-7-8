@extends('layouts.app')
@section('title', 'Daftar Layanan')
@section('content')
 <div class="max-w-6xl mx-auto">
 <div class="flex justify-between items-center mb-4">
 <h1 class="text-xl font-bold">Daftar Layanan</h1>
 <a href="{{ route('services.create') }}"
 class="bg-blue-600 text-white text-sm px-3 py-2 rounded hover:bg-blue-700">
 + Layanan Baru
 </a>
 </div>
 <form method="GET" class="bg-white p-3 rounded shadow mb-4 flex flex-wrap gap-2
text-sm">
 <input type="text" name="q" value="{{ request('q') }}"
 placeholder="Cari nama/kode" class="border-gray-300 rounded px-2 py-1">
 <select name="category_id" class="border-gray-300 rounded px-2 py-1">
 <option value="">Semua kategori</option>
 @foreach($categories as $cat)
 <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>
 {{ $cat->name }}
 </option>
 @endforeach
 </select>
 <button class="bg-slate-700 text-white px-3 py-1 rounded">Filter</button>
 </form>
 <div class="bg-white rounded-lg shadow overflow-hidden">
 <table class="min-w-full divide-y divide-gray-200 text-sm">
 <thead class="bg-gray-50">
 <tr>
 <th class="px-4 py-2 text-left">Kode</th>
 <th class="px-4 py-2 text-left">Nama</th>
 <th class="px-4 py-2 text-left">Kategori</th>
 <th class="px-4 py-2 text-center">Satuan</th>
 <th class="px-4 py-2 text-right">Harga Pusat</th>
 <th class="px-4 py-2 text-center">Estimasi</th>
 <th class="px-4 py-2 text-center">Status</th>
 <th class="px-4 py-2 text-right">Aksi</th>
 </tr>
 </thead>
 <tbody>
 @forelse($services as $service)
 <tr class="border-t">
 <td class="px-4 py-2 font-mono text-xs">{{ $service->code }}</td>
 <td class="px-4 py-2">{{ $service->name }}</td>
 <td class="px-4 py-2 text-gray-700">{{ $service->category->name ?? '-' }}</td>
 <td class="px-4 py-2 text-center">{{ $service->unit }}</td>
 <td class="px-4 py-2 text-right">Rp {{ number_format($service->base_price,
0, ',', '.') }}</td>
 <td class="px-4 py-2 text-center">{{ $service->estimated_hours }} jam</td>
 <td class="px-4 py-2 text-center">
 @if($service->is_active)
 <span class="text-green-700 text-xs">Aktif</span>
 @else
 <span class="text-red-600 text-xs">Nonaktif</span>
 @endif
 </td>
 <td class="px-4 py-2 text-right space-x-2">
 <a href="{{ route('services.edit', $service) }}"
 class="text-blue-600 text-xs hover:underline">Edit</a>
 <form method="POST" action="{{ route('services.destroy', $service) }}"
 class="inline" onsubmit="return confirm('Hapus layanan ini?')">
 @csrf @method('DELETE')
 <button class="text-red-600 text-xs hover:underline">Hapus</button>
 </form>
 </td>
 </tr>
 @empty
 <tr><td colspan="8" class="px-4 py-6 text-center text-gray-500">Belum ada
data.</td></tr>
 @endforelse
 </tbody>
 </table>
 </div>
 <div class="mt-4">{{ $services->links() }}</div>
 </div>
@endsection
