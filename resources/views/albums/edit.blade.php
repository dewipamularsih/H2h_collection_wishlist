@extends('layouts.app')
@section('title', 'Edit album')

@section('content')
@php $in = 'w-full rounded-xl border border-slate-300 px-3 py-2 text-sm'; @endphp
<h1 class="text-xl font-semibold mb-4">Edit album</h1>
<form method="POST" action="{{ route('albums.update', $album) }}" class="bg-white rounded-2xl p-5 shadow-sm border border-pink-100 grid gap-4 max-w-xl">
    @csrf @method('PUT')
    <div>
        <label class="text-xs text-slate-500">Judul</label>
        <input name="title" value="{{ old('title', $album->title) }}" required class="{{ $in }}">
    </div>
    <div>
        <label class="text-xs text-slate-500">Jenis</label>
        <select name="type" class="{{ $in }}">
            @foreach (\App\Models\Album::TYPES as $t)
                <option @selected(old('type', $album->type) === $t)>{{ $t }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="text-xs text-slate-500">Tanggal rilis</label>
        <input type="date" name="release_date" value="{{ old('release_date', $album->release_date?->toDateString()) }}" class="{{ $in }}">
    </div>
    <div class="flex gap-2">
        <button class="px-6 py-2 rounded-full bg-pink-500 text-white text-sm">Simpan</button>
        <a href="{{ route('albums.show', $album) }}" class="px-6 py-2 rounded-full bg-slate-100 text-sm">Batal</a>
    </div>
</form>
@endsection
