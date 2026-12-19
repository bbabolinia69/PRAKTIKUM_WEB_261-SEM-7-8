@extends('layouts.app')
@section('title', 'Pelanggan')
@section('content')
 <div class="max-w-6xl mx-auto">
 <div class="flex justify-between items-center mb-4">
    <h1 class="text-xl font-bold">Pelanggan</h1>
 <a href="{{ route('customers.create') }}"
 class="bg-blue-600 text-white text-sm px-3 py-2 rounded">+ Pelanggan Baru</a>
 </div>
 <form method="GET" class="bg-white p-3 rounded shadow mb-4 flex gap-2 textsm">
 <input type="text" name="q" value="{{ request('q') }}"
 placeholder="Cari nama / telepon / email"
 class="border-gray-300 rounded px-2 py-1 w-72">
 <select name="type" class="border-gray-300 rounded px-2 py-1">
 <option value="">Semua tipe</option>
 @foreach(\App\Models\Customer::TYPES as $t)
 <option value="{{ $t }}" @selected(request('type') === $t)>{{ ucfirst($t)
}}</option>
 @endforeach
 </select>
 <button class="bg-slate-700 text-white px-3 py-1 rounded">Cari</button>
 </form>
 <div class="bg-white rounded-lg shadow overflow-hidden">
 <table class="min-w-full text-sm">
 <thead class="bg-gray-50">
 <tr>
 <th class="px-4 py-2 text-left">Nama</th>
 <th class="px-4 py-2 text-left">Telepon</th>
 <th class="px-4 py-2 text-left">Tipe</th>
 <th class="px-4 py-2 text-center">Status</th>
 <th class="px-4 py-2 text-right">Aksi</th>
 </tr>
 </thead>
 <tbody>
 @forelse($customers as $c)
 <tr class="border-t">
 <td class="px-4 py-2">
 <div class="font-medium">{{ $c->name }}</div>
 <div class="text-xs text-gray-500">{{ $c->address }}</div>
 </td>
 <td class="px-4 py-2 font-mono">{{ $c->phone }}</td>
 <td class="px-4 py-2">
 <span class="text-xs px-2 py-1 rounded bg-slate-100">{{ $c->type }}</span>
 </td>
 <td class="px-4 py-2 text-center">
 @if($c->is_active)
 <span class="text-green-700 text-xs">Aktif</span>
 @else
 <span class="text-red-600 text-xs">Nonaktif</span>
 @endif
 </td>
 <td class="px-4 py-2 text-right space-x-2">
 <a href="{{ route('customers.edit', $c) }}"
 class="text-blue-600 text-xs hover:underline">Edit</a>
 <form method="POST" action="{{ route('customers.destroy', $c) }}"
 class="inline" onsubmit="return confirm('Hapus pelanggan?')">
 @csrf @method('DELETE')
 <button class="text-red-600 text-xs hover:underline">Hapus</button>
 </form>
 </td>
 </tr>
 @empty
 <tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">Belum ada
pelanggan.</td></tr>
 @endforelse
 </tbody>
 </table>
 </div>
 <div class="mt-4">{{ $customers->links() }}</div>
 </div>
@endsection