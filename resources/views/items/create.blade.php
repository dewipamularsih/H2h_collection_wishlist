@extends('layouts.app')
@section('title', 'Tambah item')

@section('content')
<h1 class="text-xl font-semibold mb-4">Tambah item</h1>
<form method="POST" action="{{ route('items.store') }}" enctype="multipart/form-data" class="bg-white rounded-2xl p-5 shadow-sm border border-pink-100">
    @csrf
    @include('items._form')
</form>
@endsection
