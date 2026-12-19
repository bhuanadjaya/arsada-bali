@extends('layouts.admin')

@section('title', $article->exists ? 'Ubah berita' : 'Tulis berita')

@section('content')
    <x-admin.page-title :title="$article->exists ? 'Ubah berita' : 'Tulis berita'">
        @if ($article->exists && $article->status === \App\Enums\ArticleStatus::Published)
            <a href="{{ route('articles.show', $article) }}" target="_blank" rel="noopener" class="btn-secondary"><x-icon name="eye" :size="16" /> Lihat</a>
        @endif
    </x-admin.page-title>

    <form method="POST" action="{{ $article->exists ? route('admin.articles.update', $article) : route('admin.articles.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @if ($article->exists) @method('PUT') @endif

        <div class="p-6 rounded-2xl bg-white border border-black/5 space-y-5">
            <x-admin.input name="title" label="Judul" :value="$article->title" required />
            <x-admin.select name="category_id" label="Kategori" :options="$categories->pluck('name', 'id')" :value="$article->category_id" required />
            <x-admin.input name="excerpt" label="Ringkasan" type="textarea" rows="3" :value="$article->excerpt" hint="Teks polos, tampil di kartu berita dan deskripsi mesin pencari. Kosongkan untuk memakai awal isi." />

            <div>
                <label for="body" class="field-label">Isi berita</label>
                <input id="body" type="hidden" name="body" value="{{ old('body', $article->body) }}">
                <trix-editor input="body" class="mt-1 prose max-w-none" aria-label="Isi berita"></trix-editor>
                @error('body')<p class="field-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="p-6 rounded-2xl bg-white border border-black/5 space-y-5">
            <h2 class="font-bold">Gambar sampul</h2>
            @if ($article->cover_url)
                <img src="{{ $article->cover_url }}" alt="Sampul saat ini" class="w-full max-w-sm aspect-[16/10] object-cover rounded-xl">
                <x-admin.checkbox name="remove_cover" label="Hapus gambar sampul" />
            @endif
            <x-admin.input name="cover" label="Unggah gambar" type="file" accept="image/jpeg,image/png,image/webp" hint="JPG/PNG/WebP, maks. 4 MB. Rasio 16:10 disarankan." />
        </div>

        <div class="p-6 rounded-2xl bg-white border border-black/5 grid gap-5 sm:grid-cols-2">
            <x-admin.select name="status" label="Status" :options="['pending' => 'Draf', 'published' => 'Terbit']" :value="$article->status ?? 'pending'" required />
            <x-admin.input name="published_at" label="Tanggal terbit (WITA)" type="datetime-local" :value="$article->published_at?->format('Y-m-d\TH:i')" hint="Kosongkan untuk memakai waktu saat ini." />
        </div>

        <div class="flex flex-wrap gap-3">
            <button type="submit" class="btn-primary">Simpan</button>
            <a href="{{ route('admin.articles.index') }}" class="btn-secondary">Kembali</a>
        </div>
    </form>

    @if ($article->exists)
        <x-admin.delete-button :action="route('admin.articles.destroy', $article)" class="mt-10" label="Hapus berita" />
    @endif
@endsection
