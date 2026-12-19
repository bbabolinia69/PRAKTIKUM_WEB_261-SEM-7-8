@extends('layouts.app')
@section('title', 'Harga Cabang')
@section('content')
 <div class="max-w-6xl mx-auto">
 <div class="flex justify-between items-center mb-4">
 <h1 class="text-xl font-bold">Harga Khusus Cabang</h1>
 <a href="{{ route('branch-prices.create') }}"
 class="bg-blue-600 text-white text-sm px-3 py-2 rounded">
 + Harga Baru
 </a>
 </div>
 <div class="bg-white p-3 rounded shadow mb-4 text-sm">
 <form method="GET" class="flex gap-2">
 <select name="branch_id" onchange="this.form.submit()"
 class="border-gray-300 rounded px-2 py-1">
 @foreach($branches as $b)
 <option value="{{ $b->id }}" @selected($b->id == $selectedBranchId)>
 {{ $b->name }}
 </option>
 @endforeach
 </select>
 </form>
 </div>
 <div class="bg-white rounded-lg shadow overflow-hidden">
 <table class="min-w-full text-sm">
 <thead class="bg-gray-50">
 <tr>
 <th class="px-4 py-2 text-left">Layanan</th>
 <th class="px-4 py-2 text-right">Harga Cabang</th>
 <th class="px-4 py-2 text-left">Berlaku Mulai</th>
 <th class="px-4 py-2 text-left">Berlaku Sampai</th>
 <th class="px-4 py-2 text-right">Aksi</th>
 </tr>
 </thead>
 <tbody>
 @forelse($prices as $p)
 <tr class="border-t">
 <td class="px-4 py-2">
 {{ $p->service->name ?? '-' }}
 <span class="text-xs text-gray-500">({{ $p->service->unit ?? '' }})</span>
 </td>
 <td class="px-4 py-2 text-right">Rp {{ number_format($p->price, 0, ',', '.') }}</td>
 <td class="px-4 py-2">{{ $p->effective_from->format('d-m-Y H:i') }}</td>
 <td class="px-4 py-2">
 {{ $p->effective_until?->format('d-m-Y H:i') ?? 'selamanya' }}
 </td>
 <td class="px-4 py-2 text-right space-x-2">
 <a href="{{ route('branch-prices.edit', $p) }}"
 class="text-blue-600 text-xs hover:underline">Edit</a>
 <form method="POST" action="{{ route('branch-prices.destroy', $p) }}"
 class="inline" onsubmit="return confirm('Hapus harga cabang ini?')">
 @csrf @method('DELETE')
 <button class="text-red-600 text-xs hover:underline">Hapus</button>
 </form>
 </td>
 </tr>
 @empty
 <tr>
 <td colspan="5" class="px-4 py-6 text-center text-gray-500">
 Belum ada harga khusus. Harga pusat akan dipakai.
 </td>
 </tr>
 @endforelse
 </tbody>
 </table>
 </div>
 <div class="mt-4">{{ $prices->links() }}</div>
 </div>
@endsection
