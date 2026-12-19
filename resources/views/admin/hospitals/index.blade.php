@extends('layouts.admin')

@section('title', 'Rumah Sakit & sumber')

@section('content')
    <x-admin.page-title title="Rumah Sakit & sumber berita" subtitle="Data RS anggota dan pengaturan pengambilan berita dari situs resminya.">
        <a href="{{ route('admin.hospitals.create') }}" class="btn-primary"><x-icon name="plus" :size="16" /> Tambah RS</a>
    </x-admin.page-title>

    <x-admin.table minWidth="900px">
        <x-slot:head><th class="p-4">#</th><th class="p-4">Rumah sakit</th><th class="p-4">Situs</th><th class="p-4">Scraping</th><th class="p-4">Mode</th><th class="p-4">Ingest terakhir</th><th class="p-4"><span class="sr-only">Aksi</span></th></x-slot:head>
        @foreach ($hospitals as $hospital)
            <tr class="{{ $hospital->is_active ? '' : 'opacity-60' }}">
                <td class="p-4 text-tinta/60">{{ $hospital->sort_order }}</td>
                <td class="p-4">
                    <span class="font-semibold">{{ $hospital->name }}</span>
                    <span class="block text-xs text-tinta/60">{{ $hospital->region->name }}@unless ($hospital->is_active) · nonaktif @endunless</span>
                </td>
                <td class="p-4 break-all">{{ $hospital->websiteHost() ?? '—' }}</td>
                <td class="p-4">
                    <span class="text-xs font-bold px-2.5 py-1 rounded-full {{ $hospital->scrape_enabled ? 'bg-hijau-50 text-hijau-800' : 'bg-black/5 text-tinta/70' }}">{{ $hospital->scrape_enabled ? 'Aktif' : 'Mati' }}</span>
                </td>
                <td class="p-4 text-xs">{{ $hospital->excerpt_only ? 'Ringkasan '.$hospital->max_excerpt_chars.' karakter' : 'Isi lengkap' }}</td>
                <td class="p-4 whitespace-nowrap">{{ format_datetime($hospital->last_ingested_at) ?: '—' }}</td>
                <td class="p-4 text-right"><a href="{{ route('admin.hospitals.edit', $hospital) }}" class="inline-flex items-center gap-1 h-11 px-3 font-bold text-hijau-700 hover:text-hijau-900"><x-icon name="edit" :size="16" /> Ubah</a></td>
            </tr>
        @endforeach
    </x-admin.table>
@endsection
