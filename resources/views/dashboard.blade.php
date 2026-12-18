@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
@php
    $maxMonth = max(1, collect($months)->max('total'));
    $maxOwned = max(1, $members->max('owned_qty'));
@endphp

<h1 class="text-xl font-semibold mb-4">Dashboard</h1>

<div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-3">
    @foreach ([
        ['Photocard dimiliki', number_format($pcOwned, 0, ',', '.').' pcs', 'text-pink-600'],
        ['Album dimiliki', number_format($albumOwned, 0, ',', '.').' pcs', 'text-violet-600'],
        ['Wishlist', $wishCount.' item', 'text-sky-600'],
        ['Duplikat untuk trade', $tradeCount.' pcs', 'text-emerald-600'],
    ] as [$label, $value, $color])
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-pink-100">
            <div class="text-xs text-slate-500">{{ $label }}</div>
            <div class="text-xl font-bold mt-1 {{ $color }}">{{ $value }}</div>
        </div>
    @endforeach
</div>

<div class="grid md:grid-cols-2 gap-3 mb-6">
    <div class="bg-white rounded-2xl p-4 shadow-sm border border-pink-100">
        <div class="text-xs text-slate-500">Total pengeluaran</div>
        <div class="text-2xl font-bold mt-1">@rp($totalSpent)</div>
    </div>
    <div class="bg-white rounded-2xl p-4 shadow-sm border border-pink-100">
        <div class="text-xs text-slate-500">Estimasi biaya wishlist (dari target harga)</div>
        <div class="text-2xl font-bold mt-1">@rp($wishBudget)</div>
    </div>
</div>

<div class="grid md:grid-cols-2 gap-4 mb-4">
    <section class="bg-white rounded-2xl p-4 shadow-sm border border-pink-100">
        <h2 class="font-semibold mb-3">Pengeluaran 6 bulan terakhir</h2>
        <div class="flex items-end gap-2 h-36">
            @foreach ($months as $m)
                <div class="flex-1 flex flex-col items-center justify-end h-full">
                    <div class="text-[10px] text-slate-500 mb-1">{{ $m['total'] ? number_format($m['total'] / 1000, 0, ',', '.').'k' : '' }}</div>
                    <div class="w-full rounded-t bg-pink-400" style="height: {{ max(2, round($m['total'] / $maxMonth * 100)) }}%"></div>
                    <div class="text-[11px] text-slate-500 mt-1">{{ $m['label'] }}</div>
                </div>
            @endforeach
        </div>
    </section>

    <section class="bg-white rounded-2xl p-4 shadow-sm border border-pink-100">
        <h2 class="font-semibold mb-3">Pengeluaran per kategori</h2>
        @foreach (\App\Models\Item::CATEGORIES as $key => $label)
            <div class="flex justify-between py-2 border-t first:border-0 text-sm">
                <span>{{ $label }} <span class="text-xs text-slate-400">({{ (int) ($byCategory[$key]->qty ?? 0) }} pcs)</span></span>
                <span class="font-medium">@rp($byCategory[$key]->total ?? 0)</span>
            </div>
        @endforeach
    </section>
</div>

<section class="bg-white rounded-2xl p-4 shadow-sm border border-pink-100 mb-4">
    <h2 class="font-semibold mb-3">Photocard per member</h2>
    <div class="grid gap-2">
        @foreach ($members as $m)
            <a href="{{ route('items.index', ['member' => $m->id, 'category' => 'photocard']) }}" class="flex items-center gap-3 text-sm hover:bg-pink-50 rounded-lg p-1">
                <span class="w-16 font-medium">{{ $m->name }}</span>
                <div class="flex-1 h-3 bg-slate-100 rounded-full overflow-hidden">
                    <div class="h-full rounded-full" style="width: {{ round(($m->owned_qty ?? 0) / $maxOwned * 100) }}%; background: {{ $m->color }}"></div>
                </div>
                <span class="w-24 text-right text-xs text-slate-500">{{ (int) $m->owned_qty }} punya · {{ $m->wish_count }} wish</span>
            </a>
        @endforeach
    </div>
</section>

<section class="bg-white rounded-2xl p-4 shadow-sm border border-pink-100">
    <h2 class="font-semibold mb-3">Terakhir ditambahkan</h2>
    @forelse ($recent as $i)
        <div class="flex justify-between items-center py-2 border-t first:border-0 text-sm">
            <div>
                <div class="font-medium">{{ $i->display_title }}</div>
                <div class="text-xs text-slate-500">{{ \App\Models\Item::CATEGORIES[$i->category] }} · {{ $i->status === 'owned' ? 'Punya' : 'Wishlist' }}</div>
            </div>
            @if ($i->status === 'owned' && $i->price !== null)
                <span class="text-xs text-slate-500">@rp($i->total)</span>
            @endif
        </div>
    @empty
        <p class="text-sm text-slate-500">Belum ada data. Mulai dari menu Tambah atau buat checklist di halaman Album.</p>
    @endforelse
</section>
@endsection
