@props(['title', 'crumb' => null, 'subtitle' => null])
<div class="bg-hijau-800 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-14">
        <nav aria-label="Breadcrumb" class="text-sm text-hijau-100">
            <a href="{{ route('home') }}" class="hover:underline">Beranda</a>
            {{ $breadcrumb ?? '' }}
            / <span aria-current="page">{{ $crumb ?? $title }}</span>
        </nav>
        <h1 class="font-display text-4xl sm:text-5xl mt-3">{{ $title }}</h1>
        @if ($subtitle)
            <p class="mt-3 text-white/80">{{ $subtitle }}</p>
        @endif
        {{ $slot }}
    </div>
</div>
