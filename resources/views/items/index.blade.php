@extends('layouts.app')
@section('title', 'Koleksi')

@section('content')
@php $isWish = request('status') === 'wishlist'; @endphp

<div class="flex items-center justify-between mb-4 gap-2 flex-wrap">
    <h1 class="text-xl font-semibold">{{ $isWish ? 'Wishlist' : (request('status') === 'owned' ? 'Koleksi' : 'Semua item') }}</h1>
    <div class="flex gap-2 text-sm">
        <a href="{{ route('items.export', request()->query()) }}" class="px-3 py-1.5 rounded-full bg-white border hover:bg-slate-50">Export CSV</a>
        <a href="{{ route('items.create', ['status' => $isWish ? 'wishlist' : 'owned']) }}" class="px-4 py-1.5 rounded-full bg-violet-500 text-white hover:bg-violet-600">+ Tambah</a>
    </div>
</div>

<form method="GET" class="flex flex-wrap gap-2 mb-5 text-sm">
    <input name="q" value="{{ request('q') }}" placeholder="Cari judul, versi, sumber" class="flex-1 min-w-[160px] rounded-full border px-4 py-2">
    <select name="status" class="rounded-full border px-3 py-2">
        <option value="">Semua status</option>
        <option value="owned" @selected(request('status') === 'owned')>Punya</option>
        <option value="wishlist" @selected(request('status') === 'wishlist')>Wishlist</option>
    </select>
    <select name="category" class="rounded-full border px-3 py-2">
        <option value="">Semua kategori</option>
        @foreach (\App\Models\Item::CATEGORIES as $k => $l)
            <option value="{{ $k }}" @selected(request('category') === $k)>{{ $l }}</option>
        @endforeach
    </select>
    <select name="member" class="rounded-full border px-3 py-2">
        <option value="">Semua member</option>
        @foreach ($members as $m)
            <option value="{{ $m->id }}" @selected(request('member') == $m->id)>{{ $m->name }}</option>
        @endforeach
    </select>
    <select name="album" class="rounded-full border px-3 py-2">
        <option value="">Semua album</option>
        @foreach ($albums as $a)
            <option value="{{ $a->id }}" @selected(request('album') == $a->id)>{{ $a->title }}</option>
        @endforeach
    </select>
    <label class="flex items-center gap-2 px-2"><input type="checkbox" name="trade" value="1" @checked(request()->boolean('trade'))> Trade</label>
    <button class="px-4 py-2 rounded-full bg-slate-800 text-white">Filter</button>
</form>

<div class="grid grid-cols-2 md:grid-cols-4 gap-3">
    @forelse ($items as $i)
        <article class="bg-white rounded-2xl border border-pink-100 shadow-sm overflow-hidden flex flex-col">
            <div class="aspect-[2/3] flex items-center justify-center relative" style="background: {{ $i->member?->color ?? '#e5e7eb' }}33">
                @if ($i->image_url)
                    <img src="{{ $i->image_url }}" alt="{{ $i->display_title }}" class="w-full h-full object-cover" loading="lazy">
                @else
                    <span class="text-4xl opacity-60">{{ $i->category === 'album' ? '💿' : ($i->category === 'photocard' ? '🃏' : '🎀') }}</span>
                @endif
                <span class="absolute top-2 left-2 text-[10px] px-2 py-0.5 rounded-full {{ $i->status === 'owned' ? 'bg-emerald-500 text-white' : 'bg-sky-500 text-white' }}">
                    {{ $i->status === 'owned' ? 'Punya' : 'Wishlist' }}
                </span>
                @if ($i->qty > 1)
                    <span class="absolute top-2 right-2 text-[10px] px-2 py-0.5 rounded-full bg-slate-800 text-white">×{{ $i->qty }}</span>
                @endif
            </div>

            <div class="p-3 flex-1 flex flex-col text-sm">
                <div class="font-medium leading-tight">{{ $i->display_title }}</div>
                <div class="text-xs text-slate-500 mt-1">
                    {{ \App\Models\Item::CATEGORIES[$i->category] }}@if ($i->card_type) · {{ $i->card_type }}@endif
                    @if ($i->for_trade) · <span class="text-emerald-600">trade</span>@endif
                </div>
                <div class="text-xs mt-1">
                    @if ($i->status === 'owned')
                        {{ $i->price !== null ? 'Rp '.number_format($i->price, 0, ',', '.') : 'Harga belum diisi' }}
                    @else
                        Target: {{ $i->target_price !== null ? 'Rp '.number_format($i->target_price, 0, ',', '.') : '-' }}
                    @endif
                </div>

                <div class="mt-auto pt-3 flex flex-wrap items-center gap-2 text-xs">
                    <a href="{{ route('items.edit', $i) }}" class="text-violet-600 hover:underline">Edit</a>
                    <form method="POST" action="{{ route('items.destroy', $i) }}" onsubmit="return confirm('Hapus item ini?')">
                        @csrf @method('DELETE')
                        <button class="text-red-500 hover:underline">Hapus</button>
                    </form>
                </div>

                @if ($i->status === 'wishlist')
                    <details class="mt-2 text-xs">
                        <summary class="cursor-pointer text-emerald-600">Sudah dapat</summary>
                        <form method="POST" action="{{ route('items.own', $i) }}" class="mt-2 grid gap-1">
                            @csrf
                            <input type="number" min="0" name="price" value="{{ $i->target_price }}" placeholder="Harga/pcs" class="rounded border px-2 py-1">
                            <input type="date" name="purchased_at" value="{{ now()->toDateString() }}" class="rounded border px-2 py-1">
                            <button class="rounded bg-emerald-500 text-white py-1">Pindah ke koleksi</button>
                        </form>
                    </details>
                @endif
            </div>
        </article>
    @empty
        <p class="col-span-full text-center text-slate-500 py-10">Belum ada item. Tambahkan lewat tombol di atas.</p>
    @endforelse
</div>

<div class="mt-5">{{ $items->links() }}</div>
@endsection
