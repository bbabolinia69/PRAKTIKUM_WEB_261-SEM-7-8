@extends('layouts.app')
@section('title', 'Edit Layanan')
@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded shadow">
 <h1 class="text-xl font-bold mb-4">Edit Layanan</h1>
 <form method="POST" action="{{ route('services.update', $service) }}">
 @method('PUT')
 @include('services._form')
 <div class="mt-4 flex gap-2"><button class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button><a href="{{ route('services.index') }}" class="px-4 py-2 border rounded">Batal</a></div>
 </form>
</div>
@endsection
