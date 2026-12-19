@extends('layouts.admin')

@section('title', 'Regulasi')

@section('content')
    <x-admin.page-title title="Regulasi & dokumen">
        <a href="{{ route('admin.regulations.create') }}" class="btn-primary"><x-icon name="plus" :size="16" /> Tambah dokumen</a>
    </x-admin.page-title>

    <x-admin.table>
        <x-slot:head><th class="p-4">Judul</th><th class="p-4">Jenis</th><th class="p-4">Nomor</th><th class="p-4">Tahun</th><th class="p-4">PDF</th><th class="p-4"><span class="sr-only">Aksi</span></th></x-slot:head>
        @forelse ($regulations as $regulation)
            <tr>
                <td class="p-4 font-semibold max-w-[320px]">{{ $regulation->title }}</td>
                <td class="p-4">{{ $regulation->type->label() }}</td>
                <td class="p-4">{{ $regulation->number ?? '—' }}</td>
                <td class="p-4">{{ $regulation->year ?? '—' }}</td>
                <td class="p-4">{{ $regulation->file_path ? 'Ada' : 'Belum' }}</td>
                <td class="p-4 text-right"><a href="{{ route('admin.regulations.edit', $regulation) }}" class="inline-flex items-center gap-1 h-11 px-3 font-bold text-hijau-700 hover:text-hijau-900"><x-icon name="edit" :size="16" /> Ubah</a></td>
            </tr>
        @empty
            <tr><td colspan="6" class="p-6 text-tinta/60">Belum ada dokumen.</td></tr>
        @endforelse
    </x-admin.table>
    {{ $regulations->links() }}
@endsection
