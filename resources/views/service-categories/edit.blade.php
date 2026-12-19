@extends('layouts.app')
@section('title', 'Edit Kategori')
@section('content')
 <div class="max-w-xl mx-auto bg-white p-6 rounded shadow">
 <h1 class="text-xl font-bold mb-4">Edit Kategori</h1>
 <form method="POST" action="{{ route('service-categories.update', $category) }}">
 @method('PUT')
 @include('service-categories._form')
 <div class="mt-4 flex gap-2">
 <button class="bg-blue-600 text-white px-4 py-2 rounded textsm">Simpan</button>
 <a href="{{ route('service-categories.index') }}"
 class="px-4 py-2 rounded text-sm border">Batal</a>
 </div>
 </form>
 </div>
@endsection
