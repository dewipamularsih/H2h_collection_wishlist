@extends('layouts.app')
@section('title', 'Edit item')

@section('content')
<h1 class="text-xl font-semibold mb-4">Edit item</h1>
<form method="POST" action="{{ route('items.update', $item) }}" enctype="multipart/form-data" class="bg-white rounded-2xl p-5 shadow-sm border border-pink-100">
    @csrf @method('PUT')
    @include('items._form')
</form>
@endsection
