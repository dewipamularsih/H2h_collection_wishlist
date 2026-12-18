@extends('layouts.app')
@section('title', $album->title)

@section('content')
@php $in = 'rounded-xl border border-slate-300 px-3 py-2 text-sm'; @endphp

<div class="flex items-start justify-between gap-2 flex-wrap mb-4">
    <div>
        <h1 class="text-xl font-semibold">{{ $album->title }}</h1>
        <div class="text-xs text-slate-500">{{ $album->type }} · {{ $album->release_date?->translatedFormat('d M Y') ?? 'tanggal belum diisi' }}</div>
    </div>
    <div class="flex gap-2 text-sm">
        <a href="{{ route('items.create', ['album' => $album->id]) }}" class="px-4 py-1.5 rounded-full bg-violet-500 text-white">+ Item album ini</a>
        <a href="{{ route('albums.edit', $album) }}" class="px-4 py-1.5 rounded-full bg-white border">Edit</a>
        <form method="POST" action="{{ route('albums.destroy', $album) }}" onsubmit="return confirm('Hapus album? Item tetap tersimpan.')">
            @csrf @method('DELETE')
            <button class="px-4 py-1.5 rounded-full bg-white border text-red-500">Hapus</button>
        </form>
    </div>
</div>

<section class="bg-white rounded-2xl p-4 shadow-sm border border-pink-100 mb-4">
    <h2 class="font-semibold mb-1">Buat checklist photocard</h2>
    <p class="text-xs text-slate-500 mb-3">Menambahkan 1 photocard wishlist untuk setiap member pada versi ini. Yang sudah ada tidak digandakan.</p>
    <form method="POST" action="{{ route('albums.checklist', $album) }}" class="flex flex-wrap gap-2">
        @csrf
        <input name="version" required placeholder="Versi, mis. Photobook ver." class="{{ $in }} flex-1 min-w-[180px]">
        <select name="card_type" class="{{ $in }}">
            @foreach (\App\Models\Item::CARD_TYPES as $t)<option>{{ $t }}</option>@endforeach
        </select>
        <button class="px-5 py-2 rounded-full bg-pink-500 text-white text-sm">Buat checklist</button>
    </form>
</section>

<section class="bg-white rounded-2xl p-4 shadow-sm border border-pink-100 mb-4 overflow-x-auto">
    <h2 class="font-semibold mb-3">Progres per member</h2>
    <table class="w-full text-sm">
        <thead class="text-xs text-slate-500 text-left">
            <tr><th class="py-1">Member</th><th class="py-1 text-center">Punya</th><th class="py-1 text-center">Wishlist</th></tr>
        </thead>
        <tbody class="divide-y">
        @foreach ($members as $m)
            @php $mine = $items->where('member_id', $m->id)->where('category', 'photocard'); @endphp
            <tr>
                <td class="py-2"><span class="inline-block w-2.5 h-2.5 rounded-full mr-2" style="background: {{ $m->color }}"></span>{{ $m->name }}</td>
                <td class="py-2 text-center text-emerald-600">{{ $mine->where('status', 'owned')->sum('qty') }}</td>
                <td class="py-2 text-center text-sky-600">{{ $mine->where('status', 'wishlist')->count() }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</section>

<section class="bg-white rounded-2xl p-4 shadow-sm border border-pink-100">
    <h2 class="font-semibold mb-3">Item di album ini</h2>
    @forelse ($items as $i)
        <div class="flex justify-between items-center py-2 border-t first:border-0 text-sm">
            <div>
                <div class="font-medium">{{ $i->display_title }}</div>
                <div class="text-xs text-slate-500">{{ \App\Models\Item::CATEGORIES[$i->category] }}@if ($i->card_type) · {{ $i->card_type }}@endif</div>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-xs px-2 py-0.5 rounded-full {{ $i->status === 'owned' ? 'bg-emerald-100 text-emerald-700' : 'bg-sky-100 text-sky-700' }}">{{ $i->status === 'owned' ? 'Punya' : 'Wishlist' }}</span>
                <a href="{{ route('items.edit', $i) }}" class="text-xs text-violet-600 hover:underline">Edit</a>
            </div>
        </div>
    @empty
        <p class="text-sm text-slate-500">Belum ada item untuk album ini.</p>
    @endforelse
</section>
@endsection
