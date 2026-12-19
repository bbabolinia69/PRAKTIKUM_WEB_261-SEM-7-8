@extends('layouts.app')
@section('title', 'Daftar Order')
@section('content')
 <div class="max-w-6xl mx-auto">
 <div class="flex justify-between items-center mb-4">
 <h1 class="text-xl font-bold">Daftar Order</h1>
 <a href="{{ route('orders.create') }}"
 class="bg-blue-600 text-white text-sm px-3 py-2 rounded hover:bg-blue-700">
 + Order Baru
 </a>
 </div>
 <form method="GET" class="bg-white p-3 rounded shadow mb-4 flex flex-wrap gap-2
text-sm">
 <input type="text" name="q" value="{{ request('q') }}"
 placeholder="Cari no. nota / pelanggan"
 class="border-gray-300 rounded px-2 py-1 w-64">
 <select name="status" class="border-gray-300 rounded px-2 py-1">
 <option value="">Semua status</option>
 @foreach($statusLabels as $key => $label)
 <option value="{{ $key }}" @selected(request('status') === $key)>
 {{ $label }}
 </option>
 @endforeach
 </select>
 <input type="date" name="from" value="{{ request('from') }}"
 class="border-gray-300 rounded px-2 py-1">
 <input type="date" name="to" value="{{ request('to') }}"
 class="border-gray-300 rounded px-2 py-1">
 <button class="bg-slate-700 text-white px-3 py-1 rounded">Filter</button>
 @if(request()->hasAny(['q','status','from','to']))
 <a href="{{ route('orders.index') }}" class="text-xs text-gray-600 underline selfcenter">
 Reset
 </a>
 @endif
 </form>
 <div class="bg-white rounded-lg shadow overflow-hidden">
 <table class="min-w-full text-sm">
 <thead class="bg-gray-50">
 <tr>
 <th class="px-4 py-2 text-left">No. Nota</th>
 <th class="px-4 py-2 text-left">Pelanggan</th>
 <th class="px-4 py-2 text-right">Total</th>
 <th class="px-4 py-2 text-center">Status</th>
 <th class="px-4 py-2 text-left">Diterima</th>
 <th class="px-4 py-2 text-right">Aksi</th>
 </tr>
 </thead>
 <tbody>
 @forelse($orders as $order)
 <tr class="border-t">
 <td class="px-4 py-2 font-mono text-xs">{{ $order->order_number }}</td>
 <td class="px-4 py-2">
 {{ $order->customer->name ?? '-' }}
 <div class="text-xs text-gray-500">{{ $order->customer->phone ?? '' }}</div>
 </td>
 <td class="px-4 py-2 text-right">
 Rp {{ number_format($order->total_amount, 0, ',', '.') }}
 </td>
 <td class="px-4 py-2 text-center">
 <span class="text-xs px-2 py-1 rounded bg-slate-100">
 {{ $order->statusLabel() }}
 </span>
 </td>
 <td class="px-4 py-2 text-xs text-gray-600">
 {{ $order->received_at->format('d-m-Y H:i') }}
 </td>
 <td class="px-4 py-2 text-right space-x-2">
 <a href="{{ route('orders.show', $order) }}"
 class="text-blue-600 text-xs hover:underline">Lihat</a>
 <a href="{{ route('orders.print', $order) }}" target="_blank"
 class="text-slate-700 text-xs hover:underline">Cetak</a>
 </td>
 </tr>
 @empty
 <tr>
 <td colspan="6" class="px-4 py-6 text-center text-gray-500">
 Belum ada order. Klik "Order Baru" untuk mulai.
 </td>
 </tr>
 @endforelse
 </tbody>
 </table>
 </div>
 <div class="mt-4">{{ $orders->links() }}</div>
 </div>
@endsection