<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'H2H Collection Tracker')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-b from-pink-50 via-violet-50 to-sky-50 text-slate-800 min-h-screen">
@php
    $nav = [
        ['Dashboard', route('dashboard'), request()->routeIs('dashboard')],
        ['Koleksi', route('items.index', ['status' => 'owned']), request()->routeIs('items.*') && request('status') !== 'wishlist'],
        ['Wishlist', route('items.index', ['status' => 'wishlist']), request()->routeIs('items.*') && request('status') === 'wishlist'],
        ['Album', route('albums.index'), request()->routeIs('albums.*')],
    ];
@endphp
<header class="bg-white/80 backdrop-blur border-b border-pink-100 sticky top-0 z-10">
    <div class="max-w-6xl mx-auto px-4 py-3 flex flex-wrap items-center gap-3">
        <a href="{{ route('dashboard') }}" class="font-bold text-pink-600 text-lg">💗 H2H Collection</a>
        <nav class="flex gap-1 text-sm">
            @foreach ($nav as [$label, $url, $active])
                <a href="{{ $url }}" class="px-3 py-1.5 rounded-full {{ $active ? 'bg-pink-500 text-white' : 'hover:bg-pink-100' }}">{{ $label }}</a>
            @endforeach
        </nav>
        <a href="{{ route('items.create') }}" class="ml-auto text-sm px-4 py-1.5 rounded-full bg-violet-500 text-white hover:bg-violet-600">+ Tambah</a>
    </div>
</header>

<main class="max-w-6xl mx-auto px-4 py-6">
    @if (session('success'))
        <div class="mb-4 rounded-xl bg-emerald-100 text-emerald-800 px-4 py-2 text-sm">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="mb-4 rounded-xl bg-red-100 text-red-800 px-4 py-2 text-sm">
            <ul class="list-disc pl-5">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    @yield('content')
</main>

<footer class="text-center text-xs text-slate-400 py-6">Tracker fan pribadi, tidak berafiliasi dengan SM Entertainment atau Hearts2Hearts.</footer>
</body>
</html>
