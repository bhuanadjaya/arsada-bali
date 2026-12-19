@extends('layouts.app')

@section('title', 'Berita')
@section('description', 'Berita ARSADA Wilayah Bali dan kabar dari situs resmi rumah sakit anggota.')

@section('content')
    <x-page-header title="Berita" subtitle="Kabar dari pengurus wilayah dan dari situs resmi rumah sakit anggota." />

    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-10 flex flex-wrap gap-10">
        <div class="min-w-0" style="flex: 999 1 560px">
            <form id="cari" method="GET" action="{{ route('articles.index') }}" role="search" class="flex flex-wrap gap-3 items-center">
                <label for="q" class="sr-only">Cari judul berita</label>
                <input id="q" name="q" type="search" value="{{ $search }}" placeholder="Cari judul berita…" class="h-11 px-4 rounded-full border border-black/10 bg-white min-w-[12rem] flex-1 focus:outline-2 focus:outline-hijau-600">

                <label for="sumber" class="sr-only">Sumber</label>
                <select id="sumber" name="sumber" class="h-11 px-4 rounded-full border border-black/10 bg-white text-sm font-semibold">
                    <option value="">Semua sumber</option>
                    <option value="arsada" @selected($source === 'arsada')>ARSADA Wilayah Bali</option>
                    <option value="rs" @selected($source === 'rs')>Semua RS anggota</option>
                </select>

                <label for="rs" class="sr-only">Rumah sakit</label>
                <select id="rs" name="rs" class="h-11 px-4 rounded-full border border-black/10 bg-white text-sm font-semibold max-w-full">
                    <option value="">Semua RS</option>
                    @foreach ($hospitals as $hospital)
                        <option value="{{ $hospital->slug }}" @selected($activeHospital?->is($hospital))>{{ $hospital->name }}</option>
                    @endforeach
                </select>

                @if ($activeCategory)
                    <input type="hidden" name="kategori" value="{{ $activeCategory->slug }}">
                @endif
                <button type="submit" class="h-11 px-5 rounded-full bg-hijau-800 text-white text-sm font-bold hover:bg-hijau-900">Terapkan</button>
            </form>

            @if ($search !== '' || $source || $activeCategory || $activeHospital)
                <p class="mt-4 text-sm text-tinta/70">
                    {{ $articles->total() }} berita ditemukan
                    @if ($activeCategory) dalam kategori <strong>{{ $activeCategory->name }}</strong>@endif.
                    <a href="{{ route('articles.index') }}" class="ml-1 font-bold text-hijau-700 underline underline-offset-2">Hapus filter</a>
                </p>
            @endif

            <div class="mt-8 space-y-5">
                @forelse ($articles as $article)
                    <x-article-row :article="$article" />
                @empty
                    <p class="text-tinta/60">Tidak ada berita yang cocok.</p>
                @endforelse
            </div>

            {{ $articles->links() }}
        </div>

        <aside class="space-y-6" style="flex: 1 1 280px">
            <div class="p-6 rounded-2xl bg-white border border-black/5">
                <h2 class="font-bold">Kategori</h2>
                <ul class="mt-3 space-y-1 text-sm">
                    @foreach ($categories as $category)
                        @php $on = $activeCategory?->is($category); @endphp
                        <li>
                            <a href="{{ route('articles.index', array_filter(['kategori' => $category->slug, 'sumber' => $source, 'q' => $search ?: null])) }}"
                               class="flex justify-between min-h-11 items-center hover:text-hijau-700 {{ $on ? 'font-bold text-hijau-800' : '' }}" @if ($on) aria-current="true" @endif>
                                <span>{{ $category->name }}</span><span class="text-tinta/60">{{ $category->articles_count }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="p-6 rounded-2xl bg-hijau-50 border border-hijau-600/15 text-sm leading-relaxed">
                <h2 class="font-bold text-hijau-900">Tentang berita RS anggota</h2>
                <p class="mt-2 text-tinta/75">Berita bertanda sumber RS diambil otomatis dari situs resmi rumah sakit. Kami menampilkan ringkasan; artikel lengkap dibaca di situs aslinya.</p>
            </div>
        </aside>
    </div>
@endsection
