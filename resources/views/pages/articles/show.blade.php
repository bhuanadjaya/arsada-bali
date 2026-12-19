@extends('layouts.app')

@section('title', $article->title)
@section('description', $article->summary(160))
@section('og_type', 'article')
@if ($article->cover_url)
    @section('og_image', $article->cover_url)
@endif
@if ($article->isExcerptOnly() && $article->source_url)
    @section('canonical', $article->source_url)
@endif

@section('content')
    <article class="max-w-3xl mx-auto px-4 sm:px-6 py-12">
        <nav aria-label="Breadcrumb" class="text-sm text-tinta/60">
            <a href="{{ route('home') }}" class="hover:underline">Beranda</a> /
            <a href="{{ route('articles.index') }}" class="hover:underline">Berita</a> /
            <span aria-current="page">{{ $article->isFromHospital() ? 'RS Anggota' : 'ARSADA Bali' }}</span>
        </nav>

        @if ($article->isFromHospital())
            <span class="mt-6 inline-flex items-center gap-2 text-xs font-bold px-3 py-1.5 rounded-full bg-merah-50 text-merah-700">Dari {{ $article->hospital?->name }}</span>
        @else
            <span class="mt-6 inline-flex items-center gap-2 text-xs font-bold px-3 py-1.5 rounded-full bg-hijau-50 text-hijau-800">ARSADA Wilayah Bali · {{ $article->category?->name }}</span>
        @endif

        <h1 class="font-display text-3xl sm:text-5xl leading-tight mt-4">{{ $article->title }}</h1>

        <p class="mt-4 text-sm text-tinta/60">
            @if ($article->isFromHospital())
                Terbit di situs sumber {{ format_date($article->displayDate(), 'j F Y') ?: '—' }}
                @if ($article->ingested_at) · Diambil {{ format_datetime($article->ingested_at) }} @endif
            @else
                <time datetime="{{ $article->published_at?->toIso8601String() }}">{{ format_date($article->published_at, 'j F Y') }}</time>
                @if ($article->author) · {{ $article->author->name }} @endif
            @endif
        </p>

        @if ($article->cover_url)
            <img src="{{ $article->cover_url }}" alt="{{ $article->title }}" class="mt-8 w-full aspect-[16/9] rounded-2xl object-cover bg-hijau-50" referrerpolicy="no-referrer">
        @endif

        <div class="mt-8 prose prose-lg max-w-none text-tinta/85 prose-headings:font-display prose-headings:text-tinta prose-a:text-hijau-700 prose-img:rounded-xl">
            @if ($article->safe_body)
                {!! $article->safe_body !!}
            @elseif ($article->excerpt)
                @foreach (preg_split('/\n{2,}/', $article->excerpt) as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            @endif
        </div>

        @if ($article->isFromHospital() && $article->source_url)
            <div class="mt-10 p-6 rounded-2xl bg-white border border-black/10 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="text-sm text-tinta/60">Sumber asli</p>
                    <p class="font-bold">{{ $article->hospital?->name }}</p>
                </div>
                <a href="{{ $article->source_url }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 h-12 px-6 rounded-full bg-hijau-800 text-white font-bold hover:bg-hijau-900">
                    Baca selengkapnya di situs RS <x-icon name="external" :size="16" />
                    <span class="sr-only">(membuka tab baru)</span>
                </a>
            </div>
        @endif

        @if ($related->isNotEmpty())
            <section class="mt-12" aria-labelledby="terkait">
                <h2 id="terkait" class="font-bold">{{ $article->isFromHospital() ? 'Berita lain dari RS ini' : 'Berita ARSADA lainnya' }}</h2>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    @foreach ($related as $item)
                        <x-article-card :article="$item" />
                    @endforeach
                </div>
            </section>
        @endif
    </article>
@endsection
