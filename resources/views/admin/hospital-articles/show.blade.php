@extends('layouts.admin')

@section('title', 'Tinjau berita RS')

@section('content')
    <x-admin.page-title title="Tinjau berita RS">
        <a href="{{ route('admin.hospital-articles.index', ['status' => $article->status->value]) }}" class="btn-secondary"><x-icon name="arrow-left" :size="16" /> Kembali</a>
    </x-admin.page-title>

    <article class="p-6 sm:p-8 rounded-2xl bg-white border border-black/5">
        <div class="flex flex-wrap items-center gap-2">
            <span class="text-xs font-bold px-2.5 py-1 rounded-full {{ $article->status->badgeClasses() }}">{{ $article->status->label() }}</span>
            <x-source-badge :article="$article" />
        </div>
        <h2 class="mt-4 font-display text-3xl leading-tight">{{ $article->title }}</h2>
        <dl class="mt-4 grid gap-2 sm:grid-cols-2 text-sm">
            <div><dt class="inline text-tinta/60">Terbit di sumber:</dt> <dd class="inline font-semibold">{{ format_datetime($article->source_published_at) ?: '—' }}</dd></div>
            <div><dt class="inline text-tinta/60">Diambil:</dt> <dd class="inline font-semibold">{{ format_datetime($article->ingested_at) }}</dd></div>
            <div class="sm:col-span-2"><dt class="inline text-tinta/60">URL sumber:</dt> <dd class="inline font-semibold break-all"><a href="{{ $article->source_url }}" target="_blank" rel="noopener" class="text-hijau-700 underline">{{ $article->source_url }}</a></dd></div>
        </dl>

        @if ($article->cover_url)
            <img src="{{ $article->cover_url }}" alt="" class="mt-6 w-full max-w-xl aspect-[16/9] object-cover rounded-xl bg-hijau-50" referrerpolicy="no-referrer">
        @endif

        <div class="mt-6 prose max-w-none">
            @if ($article->safe_body)
                {!! $article->safe_body !!}
            @else
                <p>{{ $article->excerpt ?? '(tanpa ringkasan)' }}</p>
                <p class="text-sm text-tinta/60">Mode ringkasan saja — isi lengkap dibaca di situs RS.</p>
            @endif
        </div>
    </article>

    <div class="mt-6 flex flex-wrap gap-3 items-center">
        <form method="POST" action="{{ route('admin.hospital-articles.moderate') }}" class="flex flex-wrap gap-3">
            @csrf
            <input type="hidden" name="ids[]" value="{{ $article->id }}">
            @if ($article->status !== \App\Enums\ArticleStatus::Published)
                <button name="action" value="publish" class="btn-primary">Terbitkan</button>
            @endif
            @if ($article->status !== \App\Enums\ArticleStatus::Rejected)
                <button name="action" value="reject" class="btn-secondary">Tolak</button>
            @endif
            @if ($article->status !== \App\Enums\ArticleStatus::Pending)
                <button name="action" value="pending" class="btn-secondary">Kembalikan ke antrean</button>
            @endif
        </form>
        @if ($article->status === \App\Enums\ArticleStatus::Published)
            <a href="{{ route('articles.show', $article) }}" target="_blank" rel="noopener" class="btn-secondary"><x-icon name="external" :size="16" /> Lihat di situs</a>
        @endif
        <x-admin.delete-button :action="route('admin.hospital-articles.destroy', $article)" confirm="Hapus berita ini? URL yang sama tidak akan diambil ulang oleh scraper." />
    </div>
@endsection
