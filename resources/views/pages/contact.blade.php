@extends('layouts.app')

@section('title', 'Kontak')
@section('description', 'Hubungi sekretariat ARSADA Wilayah Provinsi Bali.')

@php $org = config('arsada.organization'); @endphp

@section('content')
    <x-page-header title="Hubungi Sekretariat" crumb="Kontak" />

    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-14 grid gap-10 lg:grid-cols-2">
        <div class="space-y-5">
            <div class="p-6 rounded-2xl bg-white border border-black/5">
                <h2 class="font-bold">Sekretariat ARSADA Wilayah Bali</h2>
                <ul class="mt-3 space-y-2 text-tinta/75">
                    <li class="flex gap-2"><x-icon name="map-pin" class="mt-0.5 shrink-0 text-hijau-700" :size="18" /> {{ $org['address'] ?? '[ALAMAT SEKRETARIAT]' }}</li>
                    <li class="flex gap-2"><x-icon name="phone" class="mt-0.5 shrink-0 text-hijau-700" :size="18" /> {{ $org['phone'] ?? '[TELEPON]' }}</li>
                    <li class="flex gap-2"><x-icon name="mail" class="mt-0.5 shrink-0 text-hijau-700" :size="18" />
                        @if ($org['email'])<a href="mailto:{{ $org['email'] }}" class="underline underline-offset-2 hover:text-hijau-700">{{ $org['email'] }}</a>@else [EMAIL] @endif
                    </li>
                </ul>
                @if ($secretariatCoordinator)
                    <p class="mt-4 text-sm text-tinta/60">Koordinator Kesekretariatan: {{ $secretariatCoordinator->name }}</p>
                @endif
            </div>
            @if ($org['map_embed_url'])
                <iframe src="{{ $org['map_embed_url'] }}" title="Peta lokasi sekretariat" class="w-full aspect-[4/3] rounded-2xl border border-black/5" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            @else
                <div class="aspect-[4/3] rounded-2xl bg-hijau-50 thumb flex items-center justify-center text-sm text-hijau-800">[Peta lokasi sekretariat]</div>
            @endif
        </div>

        <form method="POST" action="{{ route('contact.store') }}" class="p-6 sm:p-8 rounded-2xl bg-white border border-black/5 space-y-5" novalidate>
            @csrf
            <h2 class="font-bold text-lg">Kirim pesan</h2>

            @if (session('status'))
                <div class="p-4 rounded-xl bg-hijau-50 text-hijau-900 font-semibold flex gap-2" role="status"><x-icon name="check" class="shrink-0" /> {{ session('status') }}</div>
            @endif

            @foreach ([['name', 'Nama', 'text', 'name'], ['email', 'Email', 'email', 'email'], ['institution', 'Instansi', 'text', 'organization']] as [$field, $label, $type, $autocomplete])
                <div>
                    <label for="{{ $field }}" class="field-label">{{ $label }}@if ($field !== 'institution') <span class="text-merah-700" aria-hidden="true">*</span>@endif</label>
                    <input id="{{ $field }}" name="{{ $field }}" type="{{ $type }}" value="{{ old($field) }}" autocomplete="{{ $autocomplete }}" @if ($field !== 'institution') required @endif
                        class="field-input" @error($field) aria-invalid="true" aria-describedby="{{ $field }}-error" @enderror>
                    @error($field)<p id="{{ $field }}-error" class="field-error">{{ $message }}</p>@enderror
                </div>
            @endforeach

            <div>
                <label for="message" class="field-label">Pesan <span class="text-merah-700" aria-hidden="true">*</span></label>
                <textarea id="message" name="message" rows="5" required class="field-textarea" @error('message') aria-invalid="true" aria-describedby="message-error" @enderror>{{ old('message') }}</textarea>
                @error('message')<p id="message-error" class="field-error">{{ $message }}</p>@enderror
            </div>

            {{-- Honeypot: disembunyikan dari pengguna & pembaca layar --}}
            <div class="hidden" aria-hidden="true">
                <label for="website">Situs web</label>
                <input id="website" name="website" type="text" tabindex="-1" autocomplete="off">
            </div>

            <button type="submit" class="h-12 px-6 rounded-full bg-merah-600 text-white font-bold hover:bg-merah-700">Kirim</button>
        </form>
    </div>
@endsection
