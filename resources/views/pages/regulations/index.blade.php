@extends('layouts.app')

@section('title', 'Regulasi & Dokumen')
@section('description', 'Peraturan perundangan terkait rumah sakit daerah dan dokumen organisasi ARSADA Wilayah Bali.')

@section('content')
    <x-page-header title="Regulasi & Dokumen" crumb="Regulasi" subtitle="Peraturan perundangan terkait rumah sakit daerah dan dokumen organisasi." />

    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-10">
        <nav class="flex flex-wrap gap-2 text-sm font-semibold" aria-label="Filter jenis dokumen">
            <a href="{{ route('regulations.index') }}" @if (! $activeType) aria-current="page" @endif
               class="h-11 px-4 rounded-full inline-flex items-center {{ $activeType ? 'bg-white border border-black/10 hover:border-hijau-600' : 'bg-hijau-800 text-white' }}">Semua</a>
            @foreach ($types as $type)
                @php $on = $activeType === $type; @endphp
                <a href="{{ route('regulations.index', ['jenis' => $type->slug()]) }}" @if ($on) aria-current="page" @endif
                   class="h-11 px-4 rounded-full inline-flex items-center {{ $on ? 'bg-hijau-800 text-white' : 'bg-white border border-black/10 hover:border-hijau-600' }}">{{ $type->label() }}</a>
            @endforeach
        </nav>

        <div class="mt-8 overflow-x-auto rounded-2xl border border-black/5 bg-white">
            <table class="w-full text-sm text-left min-w-[640px]">
                <caption class="sr-only">Daftar regulasi dan dokumen</caption>
                <thead class="bg-hijau-50 text-hijau-900">
                    <tr><th scope="col" class="p-4">Judul</th><th scope="col" class="p-4">Jenis</th><th scope="col" class="p-4">Nomor</th><th scope="col" class="p-4">Tahun</th><th scope="col" class="p-4"><span class="sr-only">Unduh</span></th></tr>
                </thead>
                <tbody class="divide-y divide-black/5">
                    @forelse ($regulations as $regulation)
                        <tr>
                            <td class="p-4 font-semibold">{{ $regulation->title }}</td>
                            <td class="p-4">{{ $regulation->type->label() }}</td>
                            <td class="p-4">{{ $regulation->number ?? '—' }}</td>
                            <td class="p-4">{{ $regulation->year ?? '—' }}</td>
                            <td class="p-4">
                                @if ($regulation->file_path)
                                    <a href="{{ route('regulations.download', $regulation) }}" class="inline-flex items-center gap-1 min-h-11 font-bold text-hijau-700 hover:text-hijau-900">
                                        <x-icon name="download" :size="16" /> PDF<span class="sr-only"> — {{ $regulation->title }}</span>
                                    </a>
                                @else
                                    <span class="text-tinta/60">Belum tersedia</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="p-6 text-tinta/60">Belum ada dokumen untuk jenis ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $regulations->links() }}
    </div>
@endsection
