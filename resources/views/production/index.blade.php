@extends('layouts.app')

@section('title', 'Papan Produksi')

@section('content')
<div class="max-w-full"
     x-data="{ regressOpen: null, regressItem: null, regressOrder: null }">

    <div class="flex justify-between items-center mb-4">
        <div>
            <h1 class="text-xl font-bold">Papan Produksi</h1>
            <p class="text-xs text-gray-500">Cabang: {{ $activeBranch->name }}</p>
        </div>
        <form method="GET" class="flex gap-2 text-sm">
            <input type="text" name="q" value="{{ request('q') }}"
                   placeholder="Cari nota / pelanggan"
                   class="border-gray-300 rounded px-2 py-1 w-64">
            <button class="bg-slate-700 text-white px-3 py-1 rounded">Cari</button>
        </form>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-300 text-green-800 p-2 rounded mb-3 text-sm">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-100 border border-red-300 text-red-800 p-2 rounded mb-3 text-sm">
            {{ session('error') }}
        </div>
    @endif
    @if($errors->any())
        <div class="bg-red-100 border border-red-300 text-red-800 p-2 rounded mb-3 text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="overflow-x-auto pb-4">
        <div class="flex gap-3" style="min-width: max-content;">
            @foreach($stageLabels as $stageKey => $stageLabel)
                @php $cards = $board[$stageKey] ?? []; @endphp
                <div class="bg-slate-100 rounded-lg shadow-sm w-72 shrink-0 flex flex-col">
                    <div class="px-3 py-2 bg-slate-200 rounded-t-lg flex justify-between items-center">
                        <span class="text-sm font-semibold">{{ $stageLabel }}</span>
                        <span class="text-xs bg-white px-2 py-0.5 rounded-full">{{ count($cards) }}</span>
                    </div>

                    <div class="p-2 space-y-2 overflow-y-auto" style="max-height: 65vh;">
                        @forelse($cards as $row)
                            @php
                                $item = $row['item'];
                                $order = $row['order'];
                            @endphp
                            <div class="bg-white rounded shadow-sm border border-gray-200 p-2 text-xs">
                                <div class="flex justify-between items-start">
                                    <div class="font-mono font-semibold text-gray-800">
                                        {{ $order->order_number }}
                                    </div>
                                    <div class="text-gray-500 text-[10px]">
                                        {{ $order->received_at->format('d/m H:i') }}
                                    </div>
                                </div>
                                <div class="text-gray-700 mt-1">{{ $item->service_name_snapshot }}</div>
                                <div class="text-gray-500 text-[11px]">
                                    {{ rtrim(rtrim(number_format($item->quantity, 3, '.', ','), '0'), '.') }}
                                    {{ $item->unit_snapshot }}
                                    · {{ $order->customer->name }}
                                </div>

                                <div class="flex gap-1 mt-2">
                                    @if($item->status !== 'received')
                                        <button type="button"
                                                @click="regressOpen = true; regressItem = {{ $item->id }}; regressOrder = {{ $order->id }}"
                                                class="text-[11px] px-2 py-1 border rounded hover:bg-gray-50">
                                            ← Prev
                                        </button>
                                    @endif
                                    @if($item->status !== 'ready')
                                        <form method="POST"
                                              action="{{ route('production.advance', [$order, $item]) }}"
                                              class="inline">
                                            @csrf
                                            <input type="hidden" name="note" value="">
                                            <button class="text-[11px] px-2 py-1 bg-blue-600 text-white rounded hover:bg-blue-700">
                                                Next →
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-[11px] text-green-700 font-medium">✓ Siap</span>
                                    @endif
                                    <a href="{{ route('production.show', $order) }}"
                                       class="ml-auto text-[11px] text-slate-600 underline self-center">detail</a>
                                </div>
                            </div>
                        @empty
                            <div class="text-center text-gray-400 text-xs py-6">—</div>
                        @endforelse
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Modal regress --}}
    <div x-show="regressOpen" x-cloak
         class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50">
        <div class="bg-white rounded shadow max-w-md w-full p-4">
            <h2 class="font-semibold mb-2">Catatan (wajib)</h2>
            <form method="POST" x-bind:action="`/production/orders/${regressOrder}/items/${regressItem}/regress`">
                @csrf
                <textarea name="note" rows="3" required
                          class="w-full border-gray-300 rounded text-sm"
                          placeholder="Contoh: noda belum hilang, cuci ulang."></textarea>
                <div class="mt-3 flex justify-end gap-2">
                    <button type="button" @click="regressOpen = false"
                            class="px-3 py-1 border rounded text-sm">Batal</button>
                    <button class="px-3 py-1 bg-red-600 text-white rounded text-sm">Kembalikan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
