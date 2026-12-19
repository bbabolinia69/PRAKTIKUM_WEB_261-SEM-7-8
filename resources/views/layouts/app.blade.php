<!DOCTYPE html>
<html lang="id">
<head>
 <meta charset="utf-8">
 <meta name="viewport" content="width=device-width, initial-scale=1">
 <meta name="csrf-token" content="{{ csrf_token() }}">
 <title>{{ config('app.name') }} — @yield('title', 'Dashboard')</title>
 @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">
 <div class="flex min-h-screen">
 {{-- Sidebar --}}
 <aside class="w-64 bg-slate-800 text-white flex flex-col shrink-0">
 <div class="p-4 text-lg font-bold border-b border-slate-700">
 {{ config('app.name') }}
 </div>
 <nav class="flex-1 p-2 space-y-1 text-sm">
    <a href="{{ route('dashboard') }}"
 class="block px-3 py-2 rounded hover:bg-slate-700 {{ request()->routeIs('dashboard') ? 'bg-slate-700' : '' }}">
 Dashboard
 </a>
 {{-- Menu modul berikutnya ditambahkan di pertemuan selanjutnya --}}
 <div class="px-3 pt-4 pb-1 text-xs uppercase tracking-wide text-slate-400">
 Modul Berikutnya
 </div>

<div class="px-3 pt-4 pb-1 text-xs uppercase tracking-wide text-slate-400">
 Master Data
</div>
<a href="{{ route('service-categories.index') }}"
 class="block px-3 py-2 rounded hover:bg-slate-700 {{ request()->routeIs('service-categories.*') ? 'bg-slate-700' : '' }}">
 Kategori Layanan
</a>
<a href="{{ route('services.index') }}"
 class="block px-3 py-2 rounded hover:bg-slate-700 {{ request()->routeIs('services.*') ?
'bg-slate-700' : '' }}">
 Layanan
</a>
<a href="{{ route('branch-prices.index') }}"
 class="block px-3 py-2 rounded hover:bg-slate-700 {{ request()->routeIs('branch-prices.*') ? 'bg-slate-700' : '' }}">
 Harga Cabang
</a>
<a href="{{ route('payment-methods.index') }}"
 class="block px-3 py-2 rounded hover:bg-slate-700 {{ request()->routeIs('payment-methods.*') ? 'bg-slate-700' : '' }}">
 Metode Pembayaran
</a>
<a href="{{ route('customers.index') }}"
 class="block px-3 py-2 rounded hover:bg-slate-700 {{ request()->routeIs('customers.*')
? 'bg-slate-700' : '' }}">
 Pelanggan
</a>


<div class="px-3 pt-4 pb-1 text-xs uppercase tracking-wide text-slate-400">
 Kasir
</div>
<a href="{{ route('orders.index') }}"
 class="block px-3 py-2 rounded hover:bg-slate-700 {{ request()->routeIs('orders.*') ? 'bgslate-700' : '' }}">
 Daftar Order
 </a>
<a href="{{ route('orders.create') }}"
 class="block px-3 py-2 rounded hover:bg-slate-700 {{ request()->routeIs('orders.create')
? 'bg-slate-700' : '' }}">
 Buat Order Baru
</a>

<div class="px-3 pt-4 pb-1 text-xs uppercase tracking-wide text-slate-400">
    Produksi
</div>

<a href="{{ route('production.index') }}"
   class="block px-3 py-2 rounded hover:bg-slate-700 {{ request()->routeIs('production.*') ? 'bg-slate-700' : '' }}">
    Papan Produksi
</a>



 <span class="block px-3 py-2 text-slate-500 text-xs">
 Kasir & Order, Produksi, Pembayaran, Pelanggan, Laporan
 </span>
 </nav>
 </aside>
 {{-- Main --}}
 <div class="flex-1 flex flex-col min-w-0">
 <header class="bg-white shadow px-6 py-3 flex items-center justify-between gap4">
 <div class="flex items-center gap-3">
 <span class="text-sm text-gray-500">Cabang aktif:</span>
 @include('partials.branch-selector')
 </div>
 <div class="flex items-center gap-3">
 <span class="text-sm text-gray-700">{{ auth()->user()->name }}</span>
 <span class="text-xs bg-slate-200 px-2 py-1 rounded">
 {{ auth()->user()->role->name ?? '-' }}
 </span>
 <form method="POST" action="{{ route('logout') }}">
 @csrf
 <button type="submit" class="text-sm text-red-600 hover:underline">
 Logout
 </button>
 </form>
 </div>
 </header>
 <main class="flex-1 p-6">
 @if(session('success'))
 <div class="bg-green-100 border border-green-300 text-green-800 p-3 rounded
mb-4 text-sm">
 {{ session('success') }}
 </div>
 @endif
 @if(session('error'))
 <div class="bg-red-100 border border-red-300 text-red-800 p-3 rounded mb-4
text-sm">
 {{ session('error') }}
 </div>
 @endif
 @if($errors->any())
 <div class="bg-red-100 border border-red-300 text-red-800 p-3 rounded mb-4 text-sm">
 <ul class="list-disc list-inside">
 @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
 </ul>
 </div>
 @endif
 @yield('content')
 </main>
 </div>
 </div>
</body>
</html>
