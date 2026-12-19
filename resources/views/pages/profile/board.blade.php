@extends('layouts.app')

@section('title', 'Susunan Pengurus')
@section('description', 'Susunan Pengurus Wilayah ARSADA Provinsi Bali periode '.($period?->name ?? '2026–2030').': dewan pembina, pengurus harian, bidang, dan anggota luar biasa.')

@section('content')
    <x-page-header title="Susunan Pengurus" crumb="Pengurus"
        :subtitle="$period ? 'Periode '.$period->name.($period->decree_number ? ' · SK No. '.$period->decree_number : '') : null" />

    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-14">
        @if (! $period)
            <x-placeholder>[Susunan pengurus belum tersedia.]</x-placeholder>
        @else
            @if ($advisory->isNotEmpty())
                <h2 class="section-label">Dewan Pembina</h2>
                <ul class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($advisory as $member)
                        <li class="p-5 rounded-xl bg-white border border-black/5 font-semibold">{{ $member->name }}</li>
                    @endforeach
                </ul>
            @endif

            @if ($executive->isNotEmpty())
                <h2 class="mt-14 section-label">Pengurus Harian</h2>
                <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($executive as $member)
                        @php $lead = $loop->first; @endphp
                        <div class="p-6 rounded-2xl {{ $lead ? 'bg-hijau-800 text-white' : 'bg-white border border-black/5' }}">
                            @if ($member->photo_url)
                                <img src="{{ $member->photo_url }}" alt="Foto {{ $member->name }}" class="w-20 h-20 rounded-full object-cover">
                            @else
                                <div class="w-20 h-20 rounded-full {{ $lead ? 'bg-white/15 text-white/80' : 'bg-hijau-50 text-hijau-800' }} thumb flex items-center justify-center text-[11px]">Foto</div>
                            @endif
                            <p class="mt-4 text-xs font-bold uppercase tracking-[.14em] {{ $lead ? 'text-hijau-100' : 'text-merah-600' }}">{{ $member->position->label() }}</p>
                            <p class="mt-1 font-bold leading-snug">{{ $member->name }}</p>
                        </div>
                    @endforeach
                </div>
            @endif

            @if ($divisions->isNotEmpty())
                <h2 class="mt-14 section-label">Bidang-bidang</h2>
                <div class="mt-4 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($divisions as $division)
                        @php $coordinator = $division->coordinator(); @endphp
                        <article class="p-6 rounded-2xl bg-white border border-black/5">
                            <p class="text-xs font-bold text-merah-600">Bidang {{ $loop->iteration }}</p>
                            <h3 class="mt-1 font-display text-xl leading-snug">{{ $division->name }}</h3>
                            @if ($coordinator)
                                <p class="mt-4 text-xs uppercase tracking-[.14em] text-tinta/60">Koordinator</p>
                                <p class="font-bold">{{ $coordinator->name }}</p>
                            @endif
                            @php $members = $division->members->reject(fn ($m) => $coordinator && $m->is($coordinator)); @endphp
                            @if ($members->isNotEmpty())
                                <p class="mt-4 text-xs uppercase tracking-[.14em] text-tinta/60">Anggota</p>
                                <ul class="mt-1 space-y-1 text-sm text-tinta/80">
                                    @foreach ($members as $member)
                                        <li>{{ $member->name }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </article>
                    @endforeach
                </div>
            @endif

            @if ($extraordinary->isNotEmpty())
                <h2 class="mt-14 section-label">Anggota Luar Biasa</h2>
                <ul class="mt-4 grid gap-3 sm:grid-cols-3">
                    @foreach ($extraordinary as $member)
                        <li class="p-5 rounded-xl bg-white border border-black/5">{{ $member->name }}</li>
                    @endforeach
                </ul>
            @endif
        @endif
    </div>
@endsection
