@extends('layouts.app')
@section('title', 'Album')

@section('content')
@php $in = 'rounded-xl border border-slate-300 px-3 py-2 text-sm'; @endphp
<h1 class="text-xl font-semibold mb-4">Album</h1>

<form method="POST" action="{{ route('albums.store') }}" class="bg-white rounded-2xl p-4 shadow-sm border border-pink-100 mb-5 flex flex-wrap gap-2">
    @csrf
    <input name="title" required placeholder="Judul album" value="{{ old('title') }}" class="{{ $in }} flex-1 min-w-[180px]">
    <select name="type" class="{{ $in }}">
        @foreach (\App\Models\Album::TYPES as $t)<option>{{ $t }}</option>@endforeach
    </select>
    <input type="date" name="release_date" value="{{ old('release_date') }}" class="{{ $in }}">
    <button class="px-5 py-2 rounded-full bg-pink-500 text-white text-sm hover:bg-pink-600">Tambah</button>
</form>

<div class="grid sm:grid-cols-2 gap-3">
    @forelse ($albums as $a)
        <a href="{{ route('albums.show', $a) }}" class="bg-white rounded-2xl p-4 shadow-sm border border-pink-100 hover:border-pink-300">
            <div class="font-semibold">{{ $a->title }}</div>
            <div class="text-xs text-slate-500 mb-3">{{ $a->type }} · {{ $a->release_date?->translatedFormat('d M Y') ?? 'tanggal belum diisi' }}</div>
            <div class="flex gap-4 text-sm">
                <span class="text-emerald-600">{{ (int) $a->owned_qty }} dimiliki</span>
                <span class="text-sky-600">{{ $a->wish_count }} wishlist</span>
            </div>
        </a>
    @empty
        <p class="text-slate-500">Belum ada album.</p>
    @endforelse
</div>
@endsection
