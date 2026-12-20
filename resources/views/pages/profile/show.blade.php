@extends('layouts.app')

@section('title', 'Profil Organisasi')
@section('description', 'Profil ARSADA Wilayah Provinsi Bali: dasar hukum, visi & misi, bidang kerja, dan dewan pembina.')

@section('content')
    <x-page-header title="Profil Organisasi" crumb="Profil" />

    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-14 grid gap-12 lg:grid-cols-3">
        <article class="lg:col-span-2 space-y-6 text-lg leading-relaxed text-tinta/85">
            <p><strong>ARSADA Wilayah Provinsi Bali</strong> adalah pengurus wilayah dari Asosiasi Rumah Sakit Daerah Seluruh Indonesia (ARSADA), yang menghimpun rumah sakit milik pemerintah provinsi dan kabupaten/kota di Bali.</p>
            <p>Ketua terpilih ditetapkan melalui Musyawarah Wilayah ARSADA Provinsi Bali pada 21 Oktober 2026. Susunan pengurus periode {{ $period?->name ?? '2026–2030' }} ditetapkan dengan Keputusan Pengurus Pusat ARSADA Nomor {{ $period?->decree_number ?? '47/ARSADA/Peng.Org/XI/2026' }} tanggal {{ $period?->decree_date ? format_date($period->decree_date, 'j F Y') : '17 November 2026' }}. Tugas dan wewenang pengurus ditetapkan pada Rapat Pleno Pertama.</p>

            <h2 class="font-display text-2xl text-tinta pt-4">Visi</h2>
            <blockquote class="p-5 rounded-xl bg-white border-l-4 border-hijau-600 font-display text-xl text-tinta leading-snug">
                Terwujudnya wadah berorganisasi Rumah Sakit Daerah se-Indonesia yang andal.
            </blockquote>

            <h2 class="font-display text-2xl text-tinta pt-4">Misi</h2>
            <ol class="space-y-3 text-base">
                @foreach ([
                    'Membangun kapasitas Rumah Sakit Daerah.',
                    'Mendorong advokasi pemerintah daerah agar memperhatikan Rumah Sakit',
                    'Mendorong advokasi pemerintah pusat agar kebijakan pemerintah pusat dilakukan sesuai dengan kebutuhan demi kemajuan Rumah Sakit Daerah.',
                    'Menyediakan dukungan sistem informasi yang berbasis digital yang terintegrasi dengan sistem informasi Rumah Sakit Daerah.'
                ] as $mission)
                    <li class="flex gap-3 p-4 rounded-xl bg-white border border-black/5"><span class="font-extrabold text-merah-600">{{ $loop->iteration }}</span><span>{{ $mission }}</span></li>
                @endforeach
            </ol>

            @if ($divisions->isNotEmpty())
                <h2 class="font-display text-2xl text-tinta pt-4">Bidang kerja</h2>
                <ol class="grid sm:grid-cols-2 gap-3 text-base">
                    @foreach ($divisions as $division)
                        <li class="flex gap-3 p-4 rounded-xl bg-white border border-black/5"><span class="font-extrabold text-merah-600">{{ $loop->iteration }}</span><span>{{ $division->name }}</span></li>
                    @endforeach
                </ol>
            @endif
        </article>

        <aside class="space-y-4">
            <div class="p-6 rounded-2xl bg-white border border-black/5">
                <h2 class="font-bold">Dasar hukum</h2>
                <ul class="mt-3 space-y-3 text-sm text-tinta/75">
                    <li>AD ARSADA Bab VIII Pasal 14, 15, 17, 19, 21</li>
                    <li>ART ARSADA Bab III Pasal 5</li>
                    <li>SK Muswil No. 07/SK/MUSWIL-ARSADA-BALI/X/2026</li>
                    @if ($period?->decree_number)
                        <li>SK PP ARSADA No. {{ $period->decree_number }}</li>
                    @endif
                </ul>
                @if ($period?->decree_file_url)
                    <a href="{{ $period->decree_file_url }}" class="mt-5 inline-flex items-center gap-2 h-11 px-4 rounded-full bg-hijau-50 text-hijau-800 text-sm font-bold hover:bg-hijau-100">
                        <x-icon name="download" :size="16" /> Unduh SK (PDF)
                    </a>
                @endif
            </div>
            @if ($advisory->isNotEmpty())
                <div class="p-6 rounded-2xl bg-merah-50 border border-merah-600/15">
                    <h2 class="font-bold">Dewan Pembina</h2>
                    <ul class="mt-3 space-y-2 text-sm">
                        @foreach ($advisory as $member)
                            <li>{{ $member->name }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <a href="{{ route('board') }}" class="inline-flex items-center gap-2 h-11 px-5 rounded-full bg-hijau-800 text-white text-sm font-bold hover:bg-hijau-900">Lihat susunan pengurus <x-icon name="arrow-right" :size="16" /></a>
        </aside>
    </div>
@endsection
