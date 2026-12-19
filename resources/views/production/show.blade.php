@extends('layouts.app')

@section('title', 'Produksi Order ' . $order->order_number)

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="flex justify-between items-center mb-4">
        <div>
            <a href="{{ route('production.index') }}" class="text-sm text-blue-600 hover:underline">
                ← Papan Produksi
            </a>
            <h1 class="text-xl font-bold font-mono">{{ $order->order_number }}</h1>
            <p class="text-xs text-gray-600">
                {{ $order->customer->name }} · Estimasi
                {{ $order->estimated_completion_at?->format('d-m-Y H:i') ?? '-' }}
            </p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('orders.show', $order) }}"
               class="px-3 py-2 border rounded text-sm">Lihat Order</a>
            @if($order->status === \App\Models\Order::STATUS_READY)
                <form method="POST" action="{{ route('production.handover', $order) }}"
                      onsubmit="return confirm('Serahkan order ini ke pelanggan?')">
                    @csrf
                    <button class="bg-green-600 text-white px-3 py-2 rounded text-sm">
                        Serahkan ke Pelanggan
                    </button>
                </form>
            @endif
        </div>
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

    <div class="space-y-4">
        @foreach($order->items as $item)
            @php
                $stages = $itemStages[$item->id] ?? [];
                $currentIdx = array_search($item->status, $stages, true);
                $next = $itemNext[$item->id] ?? null;
                $prev = $itemPrev[$item->id] ?? null;
            @endphp
            <div class="bg-white rounded shadow p-4">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <div class="font-semibold">{{ $item->service_name_snapshot }}</div>
                        <div class="text-xs text-gray-500">
                            {{ rtrim(rtrim(number_format($item->quantity, 3, '.', ','), '0'), '.') }}
                            {{ $item->unit_snapshot }}
                            · {{ $item->service->category->name ?? '-' }}
                        </div>
                    </div>
                    <div class="flex gap-2">
                        @if($prev)
                            <form method="POST"
                                  action="{{ route('production.regress', [$order, $item]) }}"
                                  onsubmit="return prompt('Catatan (wajib):') && this.note.value.length > 0"
                                  x-data="{ note: { value: '' } }">
                                @csrf
                                <input type="hidden" name="note" :value="note.value">
                                <button type="submit"
                                        class="text-xs px-3 py-1 border rounded hover:bg-gray-50">
                                    ← {{ $stageLabels[$prev] ?? $prev }}
                                </button>
                            </form>
                        @endif
                        @if($next)
                            <form method="POST"
                                  action="{{ route('production.advance', [$order, $item]) }}">
                                @csrf
                                <input type="hidden" name="note" value="">
                                <button class="text-xs px-3 py-1 bg-blue-600 text-white rounded">
                                    {{ $stageLabels[$next] ?? $next }} →
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

                {{-- Progress bar --}}
                <div class="flex items-center gap-1 overflow-x-auto">
                    @foreach($stages as $i => $stage)
                        @php
                            $done = $i < $currentIdx;
                            $active = $i === $currentIdx;
                        @endphp
                        <div class="flex items-center shrink-0">
                            <div class="text-[10px] px-2 py-1 rounded whitespace-nowrap
                                {{ $active ? 'bg-blue-600 text-white font-semibold' : ($done ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-500') }}">
                                {{ $stageLabels[$stage] ?? $stage }}
                            </div>
                            @if(!$loop->last)
                                <div class="w-4 border-t-2 {{ $done ? 'border-green-400' : 'border-gray-200' }}"></div>
                            @endif
                        </div>
                    @endforeach
                </div>

                {{-- Timeline --}}
                @php $hist = $histories[$item->id] ?? collect(); @endphp
                @if($hist->count() > 0)
                    <div class="mt-3 text-xs text-gray-600">
                        <div class="font-semibold text-gray-700 mb-1">Riwayat</div>
                        <ul class="space-y-1">
                            @foreach($hist as $h)
                                <li>
                                    <span class="text-gray-500">
                                        {{ $h->created_at->format('d-m-Y H:i') }}
                                    </span>
                                    —
                                    {{ $h->changedBy->name ?? '-' }}
                                    :
                                    {{ $stageLabels[$h->from_status] ?? $h->from_status ?? '—' }}
                                    →
                                    <strong>{{ $stageLabels[$h->to_status] ?? $h->to_status }}</strong>
                                    @if($h->note)
                                        <em class="text-gray-500">({{ $h->note }})</em>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        @endforeach
    </div>
</div>
@endsection
