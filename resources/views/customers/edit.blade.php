@extends('layouts.app')
@section('title', 'Edit Pelanggan')
@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded shadow">
 <h1 class="text-xl font-bold mb-4">Edit Pelanggan</h1>
 <form method="POST" action="{{ route('customers.update', $customer) }}">
 @method('PUT')
 @include('customers._form')
 <div class="mt-4 flex gap-2"><button class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button><a href="{{ route('customers.index') }}" class="px-4 py-2 border rounded">Batal</a></div>
 </form>
</div>
@endsection
