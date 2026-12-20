@extends('layouts.app')

@section('title', $hospital->name)
@section('description', $hospital->name.' — rumah sakit daerah '.$hospital->region->name.', anggota ARSADA Wilayah Provinsi Bali.')
@if ($hospital->logo_src)
    @section('og_image', $hospital->logo_src)
@endif

@section('content')
    <x-page-header :title="$hospital->name" :subtitle="$hospital->type->label().' · '.$hospital->region->name">
        <x-slot:breadcrumb>/ <a href="{{ route('hospitals.index') }}" class="hover:underline">RS Anggota</a></x-slot:breadcrumb>
    </x-page-header>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-14 flex flex-wrap gap-10">
        <aside class="space-y-4" style="flex: 1 1 280px">
            <div class="p-6 rounded-2xl bg-white border border-black/5">
                @if ($hospital->logo_src)
                    <img src="{{ $hospital->logo_src }}" alt="Logo {{ $hospital->name }}" class="h-20 w-auto object-contain">
                @else
                    <div class="h-16 w-16 rounded-xl bg-hijau-50 text-hijau-800 text-xl font-bold flex items-center justify-center" aria-hidden="true">{{ $hospital->initials }}</div>
                @endif
                <dl class="mt-6 space-y-4 text-sm">
                    <div><dt class="text-tinta/60">Direktur</dt><dd class="font-semibold">{{ $hospital->director_name ?? '[Nama Direktur]' }}</dd></div>
                    <div><dt class="text-tinta/60">Wilayah</dt><dd class="font-semibold">{{ $hospital->region->name }}</dd></div>
                    <div><dt class="text-tinta/60">Alamat</dt><dd class="font-semibold">{{ $hospital->address ?? '[Alamat]' }}</dd></div>
                    <div><dt class="text-tinta/60">Telepon</dt><dd class="font-semibold">{{ $hospital->phone ?? '[Telepon]' }}</dd></div>
                    <div><dt class="text-tinta/60">Email</dt><dd class="font-semibold break-all">@if ($hospital->email)<a href="mailto:{{ $hospital->email }}" class="underline underline-offset-2 hover:text-hijau-700">{{ $hospital->email }}</a>@else [Email] @endif</dd></div>
                    <div><dt class="text-tinta/60">Situs resmi</dt><dd class="font-semibold break-all">{{ $hospital->websiteHost() ?? '[URL situs resmi]' }}</dd></div>
                </dl>
                @if ($hospital->website_url)
                    <a href="{{ $hospital->website_url }}" target="_blank" rel="noopener" class="mt-6 inline-flex items-center gap-2 h-11 px-5 rounded-full bg-hijau-800 text-white text-sm font-bold hover:bg-hijau-900">
                        Kunjungi situs RS <x-icon name="external" :size="16" /><span class="sr-only">(membuka tab baru)</span>
                    </a>
                @endif
            </div>
        </aside>

        <section class="min-w-0" style="flex: 999 1 560px" aria-labelledby="berita-rs">
            <p class="section-label">Dari situs resmi RS</p>
            <h2 id="berita-rs" class="font-display text-3xl mt-2">Berita {{ $hospital->name }}</h2>
            <div class="mt-8 space-y-5">
                @forelse ($articles as $article)
                    <x-article-row :article="$article" />
                @empty
                    <p class="text-tinta/60">Belum ada berita yang diterbitkan dari rumah sakit ini.</p>
                @endforelse
            </div>
            {{ $articles->links() }}
        </section>
    </div>
@endsection
