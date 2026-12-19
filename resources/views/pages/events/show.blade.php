@extends('layouts.app')

@section('title', $event->title)
@section('description', \Illuminate\Support\Str::limit($event->description ?? $event->title, 160))
@if ($event->cover_url)
    @section('og_image', $event->cover_url)
@endif

@section('content')
    <article class="max-w-3xl mx-auto px-4 sm:px-6 py-12">
        <nav aria-label="Breadcrumb" class="text-sm text-tinta/60">
            <a href="{{ route('home') }}" class="hover:underline">Beranda</a> /
            <a href="{{ route('events.index') }}" class="hover:underline">Kegiatan</a> /
            <span aria-current="page">{{ $event->title }}</span>
        </nav>
        <span class="mt-6 inline-flex text-xs font-bold px-3 py-1.5 rounded-full {{ $event->isDone() ? 'bg-hijau-50 text-hijau-800' : 'bg-merah-50 text-merah-700' }}">{{ $event->status->label() }}</span>
        <h1 class="font-display text-3xl sm:text-5xl leading-tight mt-4">{{ $event->title }}</h1>

        <dl class="mt-6 grid gap-4 sm:grid-cols-2 text-sm">
            <div class="flex gap-3 items-start">
                <x-icon name="calendar" class="mt-0.5 text-hijau-700 shrink-0" />
                <div>
                    <dt class="text-tinta/60">Waktu</dt>
                    <dd class="font-semibold">
                        {{ format_date($event->starts_at, 'l, j F Y') }}
                        @if ($event->starts_at->format('H:i') !== '00:00'), {{ format_date($event->starts_at, 'H.i') }} WITA @endif
                        @if ($event->ends_at) – {{ format_date($event->ends_at, $event->ends_at->isSameDay($event->starts_at) ? 'H.i' : 'j F Y') }} @endif
                    </dd>
                </div>
            </div>
            <div class="flex gap-3 items-start">
                <x-icon name="map-pin" class="mt-0.5 text-hijau-700 shrink-0" />
                <div><dt class="text-tinta/60">Lokasi</dt><dd class="font-semibold">{{ $event->location ?? '[Lokasi]' }}</dd></div>
            </div>
        </dl>

        @if ($event->cover_url)
            <img src="{{ $event->cover_url }}" alt="{{ $event->title }}" class="mt-8 w-full aspect-[16/9] rounded-2xl object-cover">
        @endif

        @if ($event->description)
            <div class="mt-8 text-lg leading-relaxed text-tinta/85 space-y-5">
                @foreach (preg_split('/\n{2,}/', $event->description) as $paragraph)
                    <p>{!! nl2br(e($paragraph)) !!}</p>
                @endforeach
            </div>
        @endif

        <a href="{{ route('events.index') }}" class="mt-10 inline-flex items-center gap-2 font-bold text-hijau-700 hover:text-hijau-900"><x-icon name="arrow-left" :size="16" /> Semua kegiatan</a>
    </article>
@endsection
