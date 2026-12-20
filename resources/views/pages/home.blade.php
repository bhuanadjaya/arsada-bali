@extends('layouts.app')

@section('content')
    {{-- Hero --}}
    <section class="bg-hijau-800 text-white relative overflow-hidden" aria-labelledby="hero-title">
        <div class="absolute inset-y-0 right-0 w-1/2 hidden lg:block" aria-hidden="true">
            <div class="absolute right-[-120px] top-1/2 -translate-y-1/2 h-[520px] w-[520px] rounded-full border-[56px] border-white/5"></div>
            <div class="absolute right-[90px] top-1/2 -translate-y-1/2 h-[220px] w-[220px] rounded-full bg-merah-600/90"></div>
            <svg class="absolute right-[150px] top-1/2 -translate-y-1/2" width="100" height="100" viewBox="0 0 100 100"><path d="M38 10h24v28h28v24H62v28H38V62H10V38h28z" fill="#fff"/></svg>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-16 sm:py-24 relative">
            <div class="max-w-2xl">
                <p class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-[.18em] text-hijau-100">
                    <span class="h-2 w-2 rounded-full bg-merah-600"></span> Pengurus Wilayah · Periode {{ $period?->name ?? '2026–2030' }}
                </p>
                <h1 id="hero-title" class="font-display text-4xl sm:text-6xl leading-[1.05] mt-5">Bersama memperkuat rumah sakit daerah di Pulau Dewata.</h1>
                <p class="mt-6 text-lg text-white/80 max-w-xl">Wadah kolaborasi {{ $stats['hospitals'] }} rumah sakit milik pemerintah daerah se-Provinsi Bali untuk mutu layanan, tata kelola BLUD, dan transformasi digital.</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('hospitals.index') }}" class="inline-flex items-center h-12 px-6 rounded-full bg-white text-hijau-800 font-bold hover:bg-hijau-50">Lihat RS Anggota</a>
                    <a href="{{ route('articles.index') }}" class="inline-flex items-center h-12 px-6 rounded-full border border-white/40 font-bold hover:bg-white/10">Berita Terbaru</a>
                </div>
            </div>
        </div>
        <div class="h-2 bg-merah-600"></div>
    </section>

    {{-- Angka ringkas --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 -mt-px">
        <dl class="grid grid-cols-2 lg:grid-cols-4 bg-white border border-black/5 rounded-b-2xl shadow-sm divide-x divide-y lg:divide-y-0 divide-black/5">
            <div class="p-6"><dt class="text-sm text-tinta/60">Rumah sakit anggota</dt><dd class="text-3xl font-extrabold text-hijau-800 mt-1">{{ $stats['hospitals'] }}</dd></div>
            <div class="p-6"><dt class="text-sm text-tinta/60">Pemerintah daerah pemilik</dt><dd class="text-3xl font-extrabold text-hijau-800 mt-1">{{ $stats['regions'] }}</dd><dd class="text-xs text-tinta/60">Provinsi + {{ max($stats['regions'] - 1, 0) }} kab/kota</dd></div>
            <div class="p-6"><dt class="text-sm text-tinta/60">Bidang kepengurusan</dt><dd class="text-3xl font-extrabold text-hijau-800 mt-1">{{ $stats['divisions'] }}</dd></div>
            <div class="p-6"><dt class="text-sm text-tinta/60">Masa bakti</dt><dd class="text-3xl font-extrabold text-hijau-800 mt-1">{{ $period?->name ?? '—' }}</dd></div>
        </dl>
    </div>

    {{-- Berita terbaru --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 py-16" x-data="{ tab: 'semua' }" aria-labelledby="berita-title">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="section-label">Kabar terbaru</p>
                <h2 id="berita-title" class="font-display text-3xl sm:text-4xl mt-2">Berita ARSADA &amp; RS Anggota</h2>
            </div>
            <div class="flex flex-wrap gap-2" role="tablist" aria-label="Sumber berita">
                @foreach (['semua' => 'Semua', 'arsada' => 'ARSADA Bali', 'rs' => 'Dari RS Anggota'] as $key => $label)
                    <button type="button" role="tab" id="tab-{{ $key }}" aria-controls="panel-{{ $key }}"
                        @click="tab = '{{ $key }}'"
                        :aria-selected="(tab === '{{ $key }}').toString()" aria-selected="{{ $key === 'semua' ? 'true' : 'false' }}"
                        :class="tab === '{{ $key }}' ? 'bg-hijau-800 text-white' : 'bg-white border border-black/10 hover:border-hijau-600'"
                        class="h-11 px-4 rounded-full text-sm font-semibold {{ $key === 'semua' ? 'bg-hijau-800 text-white' : 'bg-white border border-black/10' }}">{{ $label }}</button>
                @endforeach
            </div>
        </div>

        @foreach ($news as $key => $articles)
            <div id="panel-{{ $key }}" role="tabpanel" aria-labelledby="tab-{{ $key }}" x-show="tab === '{{ $key }}'" @if ($key !== 'semua') x-cloak @endif class="mt-8">
                @if ($articles->isEmpty())
                    <p class="text-tinta/60">Belum ada berita yang diterbitkan.</p>
                @else
                    <div class="grid gap-6 lg:grid-cols-3">
                        @foreach ($articles as $article)
                            <x-article-card :article="$article" />
                        @endforeach
                    </div>
                @endif
            </div>
        @endforeach
        <div class="mt-8"><a href="{{ route('articles.index') }}" class="font-bold text-hijau-700 hover:text-hijau-900">Semua berita →</a></div>
    </section>

    {{-- Sambutan + Agenda --}}
    <div class="bg-white border-y border-black/5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-16 grid gap-12 lg:grid-cols-5">
            <section class="lg:col-span-3" aria-labelledby="sambutan-title">
                <h2 id="sambutan-title" class="section-label">Sambutan Ketua</h2>
                <div class="mt-5 flex flex-col sm:flex-row gap-6">
                    @if ($chair?->photo_url)
                        <img src="{{ $chair->photo_url }}" alt="Foto {{ $chair->name }}" class="shrink-0 w-32 h-40 rounded-2xl object-cover">
                    @else
                        <div class="shrink-0 w-32 h-40 rounded-2xl bg-hijau-50 thumb flex items-center justify-center text-xs text-hijau-800 text-center px-2">Foto Ketua</div>
                    @endif
                    <div>
                        <blockquote class="font-display text-2xl leading-snug">“{{ config('arsada.organization.chair_greeting') ?? 'Sambutan Ketua Pengurus Wilayahg' }}”</blockquote>
                        @if ($chair)
                            <p class="mt-4 font-bold">{{ $chair->name }}</p>
                            <p class="text-sm text-tinta/60">Ketua ARSADA Wilayah Provinsi Bali {{ $period?->name }}</p>
                        @endif
                        <a href="{{ route('profile') }}" class="inline-block mt-4 font-bold text-hijau-700 hover:text-hijau-900">Baca profil organisasi →</a>
                    </div>
                </div>
            </section>
            <section class="lg:col-span-2" aria-labelledby="agenda-title">
                <h2 id="agenda-title" class="section-label">Agenda</h2>
                @if ($events->isEmpty())
                    <p class="mt-5 text-tinta/60">Belum ada agenda.</p>
                @else
                    <ul class="mt-5 divide-y divide-black/5">
                        @foreach ($events as $event)
                            <li class="py-4 flex gap-4">
                                <div class="w-16 shrink-0 text-center rounded-xl bg-hijau-50 py-2">
                                    <div class="text-xl font-extrabold text-hijau-800">{{ format_date($event->starts_at, 'j') }}</div>
                                    <div class="text-[11px] text-tinta/70">{{ format_date($event->starts_at, 'M Y') }}</div>
                                </div>
                                <div>
                                    <a href="{{ route('events.show', $event) }}" class="font-bold hover:text-hijau-700">{{ $event->title }}</a>
                                    <p class="text-sm text-tinta/60">{{ $event->location ?? $event->status->label() }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
                <a href="{{ route('events.index') }}" class="inline-block mt-4 font-bold text-hijau-700 hover:text-hijau-900">Semua kegiatan →</a>
            </section>
        </div>
    </div>

    {{-- RS anggota --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 py-16" aria-labelledby="rs-title">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <h2 id="rs-title" class="font-display text-3xl sm:text-4xl">Rumah Sakit Anggota</h2>
            <a href="{{ route('hospitals.index') }}" class="font-bold text-hijau-700 hover:text-hijau-900">Lihat semua {{ $hospitalCount }} RS →</a>
        </div>
        <div class="mt-8 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($hospitals as $hospital)
                <a href="{{ route('hospitals.show', $hospital) }}" class="flex items-center gap-3 p-4 rounded-xl bg-white border border-black/5 hover:border-hijau-600">
                    @if ($hospital->logo_src)
                        <img src="{{ $hospital->logo_src }}" alt="" class="h-11 w-11 shrink-0 rounded-full object-contain bg-white" loading="lazy">
                    @else
                        <span class="h-11 w-11 shrink-0 rounded-full bg-hijau-50 text-hijau-800 font-bold text-sm flex items-center justify-center" aria-hidden="true">{{ $hospital->initials }}</span>
                    @endif
                    <span class="min-w-0"><span class="block font-semibold truncate">{{ $hospital->name }}</span><span class="block text-xs text-tinta/60">{{ $hospital->region->name }}</span></span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Tautan terkait --}}
    <div class="border-t border-black/5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-10 flex flex-wrap items-center gap-x-10 gap-y-2 text-sm font-semibold text-tinta/60">
            <span class="text-xs uppercase tracking-[.18em]">Tautan terkait</span>
            @foreach (config('arsada.related_links') as $link)
                @if ($link['url'])
                    <a href="{{ $link['url'] }}" target="_blank" rel="noopener" class="inline-flex min-h-11 items-center hover:text-hijau-700">{{ $link['label'] }}</a>
                @else
                    <span class="inline-flex min-h-11 items-center">{{ $link['label'] }}</span>
                @endif
            @endforeach
        </div>
    </div>
@endsection
