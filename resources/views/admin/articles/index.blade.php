@extends('layouts.admin')

@section('title', 'Berita ARSADA')

@section('content')
    <x-admin.page-title title="Berita ARSADA" subtitle="Berita, opini, dan pengumuman yang ditulis pengurus.">
        <a href="{{ route('admin.articles.create') }}" class="btn-primary"><x-icon name="plus" :size="16" /> Tulis berita</a>
    </x-admin.page-title>

    <form method="GET" class="mb-6 flex gap-2" role="search">
        <label for="q" class="sr-only">Cari judul</label>
        <input id="q" name="q" type="search" value="{{ $search }}" placeholder="Cari judul…" class="field-input mt-0 rounded-full max-w-sm">
        <button class="btn-secondary">Cari</button>
    </form>

    <x-admin.table>
        <x-slot:head><th class="p-4">Judul</th><th class="p-4">Kategori</th><th class="p-4">Status</th><th class="p-4">Tanggal</th><th class="p-4"><span class="sr-only">Aksi</span></th></x-slot:head>
        @forelse ($articles as $article)
            <tr>
                <td class="p-4 font-semibold max-w-[320px]">{{ $article->title }}</td>
                <td class="p-4">{{ $article->category?->name }}</td>
                <td class="p-4">
                    <span class="text-xs font-bold px-2.5 py-1 rounded-full {{ $article->status->badgeClasses() }}">{{ $article->status === \App\Enums\ArticleStatus::Pending ? 'Draf' : $article->status->label() }}</span>
                </td>
                <td class="p-4 whitespace-nowrap">{{ format_date($article->published_at ?? $article->created_at) }}</td>
                <td class="p-4 whitespace-nowrap text-right">
                    <a href="{{ route('admin.articles.edit', $article) }}" class="inline-flex items-center gap-1 h-11 px-3 font-bold text-hijau-700 hover:text-hijau-900"><x-icon name="edit" :size="16" /> Ubah</a>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="p-6 text-tinta/60">Belum ada berita.</td></tr>
        @endforelse
    </x-admin.table>
    {{ $articles->links() }}
@endsection
