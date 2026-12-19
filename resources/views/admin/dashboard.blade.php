@extends('layouts.admin')

@section('title', 'Dasbor')

@section('content')
    <x-admin.page-title title="Dasbor" subtitle="Ringkasan konten situs ARSADA Wilayah Bali." />

    <dl class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="p-5 rounded-xl bg-white border border-black/5">
            <dt class="text-sm text-tinta/60">Berita RS menunggu moderasi</dt>
            <dd class="text-3xl font-extrabold text-hijau-800 mt-1">{{ $pendingHospitalArticles }}</dd>
        </div>
        <div class="p-5 rounded-xl bg-white border border-black/5">
            <dt class="text-sm text-tinta/60">Berita terbit</dt>
            <dd class="text-3xl font-extrabold text-hijau-800 mt-1">{{ $publishedArticles }}</dd>
        </div>
        <div class="p-5 rounded-xl bg-white border border-black/5">
            <dt class="text-sm text-tinta/60">Pesan belum dibaca</dt>
            <dd class="text-3xl font-extrabold text-hijau-800 mt-1">{{ $unreadMessages }}</dd>
        </div>
        <div class="p-5 rounded-xl bg-white border border-black/5">
            <dt class="text-sm text-tinta/60">Agenda akan datang</dt>
            <dd class="text-3xl font-extrabold text-hijau-800 mt-1">{{ $upcomingEvents }}</dd>
        </div>
    </dl>

    <div class="mt-6 grid gap-4 sm:grid-cols-3">
        <div class="p-5 rounded-xl bg-white border border-black/5"><p class="text-sm text-tinta/60">Ingest terakhir</p><p class="font-bold mt-1">{{ $lastIngestedAt ? format_datetime(\Illuminate\Support\Carbon::parse($lastIngestedAt)) : 'Belum pernah' }}</p></div>
        <div class="p-5 rounded-xl bg-white border border-black/5"><p class="text-sm text-tinta/60">Sumber aktif</p><p class="font-bold mt-1">{{ $activeSources }} dari {{ $hospitalCount }} RS</p></div>
        <div class="p-5 rounded-xl bg-white border border-black/5"><p class="text-sm text-tinta/60">Mode terbit</p><p class="font-bold mt-1">{{ config('arsada.ingest.auto_publish') ? 'Terbit otomatis' : 'Moderasi manual' }}</p></div>
    </div>

    <section class="mt-10">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <h2 class="text-lg font-extrabold">Antrean terbaru</h2>
            <a href="{{ route('admin.hospital-articles.index') }}" class="font-bold text-hijau-700 hover:text-hijau-900">Buka antrean moderasi →</a>
        </div>
        @if ($latestPending->isEmpty())
            <p class="mt-4 text-tinta/60">Tidak ada berita yang menunggu moderasi.</p>
        @else
            <ul class="mt-4 divide-y divide-black/5 rounded-2xl bg-white border border-black/5">
                @foreach ($latestPending as $article)
                    <li class="p-4 flex flex-wrap justify-between gap-2">
                        <a href="{{ route('admin.hospital-articles.show', $article) }}" class="font-semibold hover:text-hijau-700">{{ $article->title }}</a>
                        <span class="text-sm text-tinta/60">{{ $article->hospital?->name }} · {{ format_date($article->ingested_at) }}</span>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
@endsection
