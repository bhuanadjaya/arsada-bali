@extends('layouts.app')

@section('title', 'Rumah Sakit Anggota')
@section('description', 'Daftar rumah sakit daerah anggota ARSADA Wilayah Provinsi Bali.')

@section('content')
    <x-page-header title="Rumah Sakit Anggota" crumb="RS Anggota"
        subtitle="{{ $hospitals->count() }} rumah sakit daerah{{ $activeRegion ? ' di '.$activeRegion->name : '' }} — anggota biasa ARSADA Wilayah Bali." />

    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-10">
        <nav class="flex flex-wrap gap-2" aria-label="Filter wilayah">
            <a href="{{ route('hospitals.index') }}" @if (! $activeRegion) aria-current="page" @endif
               class="h-11 px-4 rounded-full text-sm font-semibold inline-flex items-center {{ $activeRegion ? 'bg-white border border-black/10 hover:border-hijau-600' : 'bg-hijau-800 text-white' }}">Semua</a>
            @foreach ($regions as $region)
                @php $on = $activeRegion?->is($region); @endphp
                <a href="{{ route('hospitals.index', ['wilayah' => $region->slug]) }}" @if ($on) aria-current="page" @endif
                   class="h-11 px-4 rounded-full text-sm font-semibold inline-flex items-center {{ $on ? 'bg-hijau-800 text-white' : 'bg-white border border-black/10 hover:border-hijau-600' }}">{{ $region->name }}</a>
            @endforeach
        </nav>

        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($hospitals as $hospital)
                <x-hospital-card :hospital="$hospital" />
            @empty
                <p class="text-tinta/60">Tidak ada rumah sakit di wilayah ini.</p>
            @endforelse
        </div>
    </div>
@endsection
