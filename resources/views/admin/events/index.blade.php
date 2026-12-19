@extends('layouts.admin')

@section('title', 'Kegiatan')

@section('content')
    <x-admin.page-title title="Kegiatan & agenda">
        <a href="{{ route('admin.events.create') }}" class="btn-primary"><x-icon name="plus" :size="16" /> Tambah kegiatan</a>
    </x-admin.page-title>

    <x-admin.table>
        <x-slot:head><th class="p-4">Kegiatan</th><th class="p-4">Tanggal</th><th class="p-4">Lokasi</th><th class="p-4">Status</th><th class="p-4"><span class="sr-only">Aksi</span></th></x-slot:head>
        @forelse ($events as $event)
            <tr>
                <td class="p-4 font-semibold">{{ $event->title }}</td>
                <td class="p-4 whitespace-nowrap">{{ format_date($event->starts_at) }}</td>
                <td class="p-4">{{ $event->location ?? '—' }}</td>
                <td class="p-4"><span class="text-xs font-bold px-2.5 py-1 rounded-full {{ $event->isDone() ? 'bg-hijau-50 text-hijau-800' : 'bg-merah-50 text-merah-700' }}">{{ $event->status->label() }}</span></td>
                <td class="p-4 text-right"><a href="{{ route('admin.events.edit', $event) }}" class="inline-flex items-center gap-1 h-11 px-3 font-bold text-hijau-700 hover:text-hijau-900"><x-icon name="edit" :size="16" /> Ubah</a></td>
            </tr>
        @empty
            <tr><td colspan="5" class="p-6 text-tinta/60">Belum ada kegiatan.</td></tr>
        @endforelse
    </x-admin.table>
    {{ $events->links() }}
@endsection
