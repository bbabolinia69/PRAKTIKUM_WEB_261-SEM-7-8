@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
 <div class="max-w-5xl mx-auto space-y-6">
 <div>
 <h1 class="text-2xl font-bold text-gray-800">Selamat datang, {{ $user->name
}}</h1>
 <p class="text-sm text-gray-600">
 Role: <strong>{{ $user->role->name ?? '-' }}</strong>
 @if($activeBranch)
 · Cabang aktif: <strong>{{ $activeBranch->name }}</strong>
 @endif
 </p>
 </div>
 <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
 <div class="bg-white rounded-lg shadow p-4">
 <div class="text-xs uppercase text-gray-500">Total Order Hari Ini</div>
 <div class="text-2xl font-bold text-gray-800">—</div>
 <div class="text-xs text-gray-400 mt-1">Aktif pada pertemuan 3</div>
 </div>
 <div class="bg-white rounded-lg shadow p-4">
 <div class="text-xs uppercase text-gray-500">Order Dalam Proses</div>
 <div class="text-2xl font-bold text-gray-800">—</div>
 <div class="text-xs text-gray-400 mt-1">Aktif pada pertemuan 4</div>
 </div>
 <div class="bg-white rounded-lg shadow p-4">
 <div class="text-xs uppercase text-gray-500">Omzet Hari Ini</div>
 <div class="text-2xl font-bold text-gray-800">—</div>
 <div class="text-xs text-gray-400 mt-1">Aktif pada pertemuan 5–6</div>
 </div>
 </div>
 <div class="bg-blue-50 border border-blue-200 text-blue-800 rounded-lg p-4 textsm">
 <p class="font-medium mb-1">Fondasi aplikasi berhasil dipasang.</p>
 <p>Pertemuan 1 fokus pada auth, cabang, role, dan branch scope. Menu order,
produksi, dan pembayaran akan diaktifkan pada pertemuan berikutnya.</p>
 </div>
 </div>
@endsection