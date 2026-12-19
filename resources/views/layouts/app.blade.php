@php
    $org = config('arsada.organization');
    $pageTitle = trim($__env->yieldContent('title'));
    $fullTitle = $pageTitle ? $pageTitle.' — '.$org['short_name'] : $org['short_name'].' — Asosiasi Rumah Sakit Daerah Provinsi Bali';
    $description = trim($__env->yieldContent('description')) ?: 'Pengurus Wilayah Asosiasi Rumah Sakit Daerah Seluruh Indonesia (ARSADA) Provinsi Bali: wadah kolaborasi rumah sakit milik pemerintah daerah se-Bali.';
    $ogImage = trim($__env->yieldContent('og_image')) ?: asset('images/logo-arsada.png');
    $nav = [
        ['home', 'Beranda', 'home'],
        ['profile', 'Profil', 'profile'],
        ['board', 'Pengurus', 'board'],
        ['hospitals.index', 'RS Anggota', 'hospitals.*'],
        ['articles.index', 'Berita', 'articles.*'],
        ['events.index', 'Kegiatan', 'events.*'],
        ['regulations.index', 'Regulasi', 'regulations.*'],
        ['contact', 'Kontak', 'contact'],
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $fullTitle }}</title>
    <meta name="description" content="{{ $description }}">
    @hasSection('canonical')
        <link rel="canonical" href="@yield('canonical')">
    @else
        <link rel="canonical" href="{{ url()->current() }}">
    @endif
    <meta property="og:site_name" content="{{ $org['short_name'] }}">
    <meta property="og:locale" content="id_ID">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="{{ $pageTitle ?: $org['short_name'] }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-arsada.png') }}">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen flex flex-col">
<a href="#konten" class="sr-only focus:not-sr-only focus:absolute focus:z-50 focus:top-2 focus:left-2 focus:bg-white focus:px-4 focus:py-3 focus:rounded-lg focus:font-bold">Lewati ke konten</a>

<header class="bg-white border-b border-black/5 sticky top-0 z-40" x-data="{ open: false }" @keydown.escape.window="open = false">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="flex items-center justify-between gap-4 h-20">
            <a href="{{ route('home') }}" class="flex items-center gap-3 min-w-0">
                <img src="{{ asset('images/logo-arsada.png') }}" alt="Logo ARSADA" class="h-14 w-auto shrink-0" width="65" height="56">
                <span class="leading-tight min-w-0">
                    <span class="block font-extrabold text-lg tracking-tight text-hijau-800">ARSADA <span class="text-merah-600">Wilayah Bali</span></span>
                    <span class="block text-xs text-tinta/60 truncate">Asosiasi Rumah Sakit Daerah · Provinsi Bali</span>
                </span>
            </a>
            <nav class="hidden lg:flex items-stretch h-full text-sm font-semibold text-tinta/75" aria-label="Menu utama">
                @foreach ($nav as [$route, $label, $pattern])
                    <a href="{{ route($route) }}" class="nav-link px-3 flex items-center hover:text-hijau-700" @if (request()->routeIs($pattern)) aria-current="page" @endif>{{ $label }}</a>
                @endforeach
            </nav>
            <div class="flex items-center gap-2">
                <a href="{{ route('articles.index') }}#cari" class="hidden sm:inline-flex items-center justify-center h-11 w-11 rounded-full hover:bg-black/5" aria-label="Cari berita">
                    <x-icon name="search" />
                </a>
                <button type="button" class="lg:hidden inline-flex items-center justify-center h-11 w-11 rounded-full hover:bg-black/5" :aria-label="open ? 'Tutup menu' : 'Buka menu'" aria-label="Buka menu" aria-controls="menu-seluler" :aria-expanded="open.toString()" aria-expanded="false" @click="open = !open">
                    <x-icon name="menu" :size="22" x-show="!open" />
                    <x-icon name="close" :size="22" x-show="open" x-cloak />
                </button>
            </div>
        </div>
    </div>
    <nav id="menu-seluler" class="lg:hidden border-t border-black/5 bg-white" aria-label="Menu seluler" x-show="open" x-cloak>
        <div class="max-w-7xl mx-auto px-4 py-2 grid grid-cols-2 gap-1 text-sm font-semibold">
            @foreach ($nav as [$route, $label, $pattern])
                <a href="{{ route($route) }}" class="px-3 py-3 rounded-lg hover:bg-hijau-50 @if (request()->routeIs($pattern)) bg-hijau-50 text-hijau-800 @endif" @if (request()->routeIs($pattern)) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
        </div>
    </nav>
</header>

<main id="konten" class="flex-1">
    @yield('content')
</main>

<footer class="bg-hijau-900 text-white/80">
    <div class="h-1.5 bg-merah-600"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-14 grid gap-10 sm:grid-cols-2 lg:grid-cols-4 text-sm">
        <div class="lg:col-span-2">
            <div class="flex items-center gap-3">
                <span class="bg-white rounded-xl p-1.5"><img src="{{ asset('images/logo-arsada.png') }}" alt="" class="h-12 w-auto" width="56" height="48"></span>
                <span class="font-extrabold text-white text-lg">{{ $org['short_name'] }}</span>
            </div>
            <p class="mt-4 max-w-md">Pengurus Wilayah Asosiasi Rumah Sakit Daerah Seluruh Indonesia, Provinsi Bali.</p>
            <p class="mt-3">{{ $org['address'] ?? '[ALAMAT SEKRETARIAT]' }} · {{ $org['email'] ?? '[EMAIL]' }}</p>
        </div>
        <div>
            <h2 class="font-bold text-white">Organisasi</h2>
            <ul class="mt-3 space-y-1">
                <li><a href="{{ route('profile') }}" class="inline-flex min-h-11 items-center hover:text-white">Profil</a></li>
                <li><a href="{{ route('board') }}" class="inline-flex min-h-11 items-center hover:text-white">Pengurus</a></li>
                <li><a href="{{ route('hospitals.index') }}" class="inline-flex min-h-11 items-center hover:text-white">RS Anggota</a></li>
                <li><a href="{{ route('regulations.index') }}" class="inline-flex min-h-11 items-center hover:text-white">Regulasi</a></li>
            </ul>
        </div>
        <div>
            <h2 class="font-bold text-white">Informasi</h2>
            <ul class="mt-3 space-y-1">
                <li><a href="{{ route('articles.index') }}" class="inline-flex min-h-11 items-center hover:text-white">Berita</a></li>
                <li><a href="{{ route('events.index') }}" class="inline-flex min-h-11 items-center hover:text-white">Kegiatan</a></li>
                <li><a href="{{ route('contact') }}" class="inline-flex min-h-11 items-center hover:text-white">Kontak</a></li>
                <li><a href="https://arsada.org" target="_blank" rel="noopener" class="inline-flex min-h-11 items-center hover:text-white">ARSADA Pusat</a></li>
            </ul>
        </div>
    </div>
    <div class="border-t border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-5 text-xs text-white/70">© {{ now()->year }} {{ $org['name'] }}</div>
    </div>
</footer>
</body>
</html>
