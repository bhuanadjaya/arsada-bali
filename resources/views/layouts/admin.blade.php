@php
    $menu = [
        ['admin.dashboard', 'Dasbor', 'admin.dashboard', false],
        ['admin.articles.index', 'Berita ARSADA', 'admin.articles.*', false],
        ['admin.hospital-articles.index', 'Berita RS (scraping)', 'admin.hospital-articles.*', false],
        ['admin.hospitals.index', 'Rumah Sakit & sumber', 'admin.hospitals.*', true],
        ['admin.board.periods.index', 'Pengurus', 'admin.board.*', true],
        ['admin.events.index', 'Kegiatan', 'admin.events.*', false],
        ['admin.regulations.index', 'Regulasi', 'admin.regulations.*', false],
        ['admin.messages.index', 'Pesan kontak', 'admin.messages.*', false],
        ['admin.users.index', 'Pengguna & token API', 'admin.users.*', true],
    ];
    $unread = \App\Models\ContactMessage::whereNull('read_at')->count();
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Panel Admin') — ARSADA Wilayah Bali</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-arsada.png') }}">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/admin.js'])
</head>
<body class="min-h-screen">
<header class="bg-white border-b border-black/5">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 min-w-0">
            <img src="{{ asset('images/logo-arsada.png') }}" alt="Logo ARSADA" class="h-10 w-auto">
            <span class="font-extrabold text-hijau-800 truncate">ARSADA <span class="text-merah-600">Wilayah Bali</span> <span class="font-semibold text-tinta/60">· Admin</span></span>
        </a>
        <div class="flex items-center gap-2 text-sm">
            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="hidden sm:inline-flex items-center gap-1 h-11 px-3 rounded-full hover:bg-black/5 font-semibold">Lihat situs <x-icon name="external" :size="14" /></a>
            <span class="hidden md:inline text-tinta/60">{{ auth()->user()->name }} · {{ auth()->user()->role->label() }}</span>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="inline-flex items-center gap-1 h-11 px-3 rounded-full hover:bg-black/5 font-semibold"><x-icon name="logout" :size="16" /> Keluar</button>
            </form>
        </div>
    </div>
</header>

<div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 flex flex-wrap gap-8">
    <nav class="rounded-2xl bg-tinta text-white p-5 space-y-1 text-sm self-start" style="flex: 1 1 220px" aria-label="Menu admin">
        <p class="text-xs uppercase tracking-[.18em] text-white/60 px-3 pb-2">Panel Admin</p>
        @foreach ($menu as [$route, $label, $pattern, $adminOnly])
            @continue($adminOnly && ! auth()->user()->isAdmin())
            @php $on = request()->routeIs($pattern); @endphp
            <a href="{{ route($route) }}" class="flex items-center justify-between px-3 min-h-11 rounded-lg {{ $on ? 'bg-white/10 font-semibold' : 'hover:bg-white/10' }}" @if ($on) aria-current="page" @endif>
                <span>{{ $label }}</span>
                @if ($route === 'admin.messages.index' && $unread)
                    <span class="text-xs font-bold px-2 py-0.5 rounded-full bg-merah-600">{{ $unread }}</span>
                @endif
            </a>
        @endforeach
    </nav>

    <main class="min-w-0" style="flex: 999 1 560px">
        @if (session('status'))
            <div class="mb-6 p-4 rounded-xl bg-hijau-50 text-hijau-900 font-semibold flex gap-2" role="status"><x-icon name="check" class="shrink-0" /> {{ session('status') }}</div>
        @endif
        @if ($errors->any() && ! isset($hideErrorSummary))
            <div class="mb-6 p-4 rounded-xl bg-merah-50 text-merah-700" role="alert">
                <p class="font-bold">Periksa kembali isian berikut:</p>
                <ul class="mt-1 list-disc pl-5 text-sm">
                    @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</div>
</body>
</html>
