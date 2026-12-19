@extends('layouts.admin')

@section('title', 'Pengurus')

@section('content')
    <x-admin.page-title title="Pengurus" subtitle="Susunan pengurus per periode. Ubah hanya berdasarkan SK/sumber resmi.">
        <a href="{{ route('admin.board.periods.create') }}" class="btn-primary"><x-icon name="plus" :size="16" /> Periode baru</a>
    </x-admin.page-title>

    <x-admin.table minWidth="600px">
        <x-slot:head><th class="p-4">Periode</th><th class="p-4">SK</th><th class="p-4">Bidang/kelompok</th><th class="p-4">Status</th><th class="p-4"><span class="sr-only">Aksi</span></th></x-slot:head>
        @foreach ($periods as $period)
            <tr>
                <td class="p-4 font-semibold">{{ $period->name }}</td>
                <td class="p-4">{{ $period->decree_number ?? '—' }}@if ($period->decree_date)<span class="block text-xs text-tinta/60">{{ format_date($period->decree_date, 'j F Y') }}</span>@endif</td>
                <td class="p-4">{{ $period->divisions_count }}</td>
                <td class="p-4">@if ($period->is_current)<span class="text-xs font-bold px-2.5 py-1 rounded-full bg-hijau-50 text-hijau-800">Berjalan</span>@endif</td>
                <td class="p-4 text-right"><a href="{{ route('admin.board.periods.edit', $period) }}" class="inline-flex items-center gap-1 h-11 px-3 font-bold text-hijau-700 hover:text-hijau-900"><x-icon name="edit" :size="16" /> Kelola</a></td>
            </tr>
        @endforeach
    </x-admin.table>
@endsection
