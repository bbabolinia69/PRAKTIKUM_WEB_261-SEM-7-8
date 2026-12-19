@extends('layouts.app')
@section('title', 'Edit Metode Pembayaran')
@section('content')
<div class="max-w-xl mx-auto bg-white p-6 rounded shadow"><h1 class="text-xl font-bold mb-4">Edit Metode Pembayaran</h1><form method="POST" action="{{ route('payment-methods.update', $method) }}">@method('PUT') @include('payment-methods._form')<div class="mt-4 flex gap-2"><button class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button><a href="{{ route('payment-methods.index') }}" class="px-4 py-2 border rounded">Batal</a></div></form></div>
@endsection
