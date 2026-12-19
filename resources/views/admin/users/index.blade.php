@extends('layouts.admin')

@section('title', 'Pengguna')

@section('content')
    <x-admin.page-title title="Pengguna & token API" subtitle="Admin & editor masuk ke panel; akun scraper hanya memakai token API.">
        <a href="{{ route('admin.users.create') }}" class="btn-primary"><x-icon name="plus" :size="16" /> Tambah pengguna</a>
    </x-admin.page-title>

    <x-admin.table minWidth="600px">
        <x-slot:head><th class="p-4">Nama</th><th class="p-4">Email</th><th class="p-4">Peran</th><th class="p-4">Token API</th><th class="p-4"><span class="sr-only">Aksi</span></th></x-slot:head>
        @foreach ($users as $user)
            <tr>
                <td class="p-4 font-semibold">{{ $user->name }}@if ($user->is(auth()->user())) <span class="text-xs text-tinta/60">(Anda)</span>@endif</td>
                <td class="p-4">{{ $user->email }}</td>
                <td class="p-4">{{ $user->role->label() }}</td>
                <td class="p-4">{{ $user->tokens_count ?: '—' }}</td>
                <td class="p-4 text-right"><a href="{{ route('admin.users.edit', $user) }}" class="inline-flex items-center gap-1 h-11 px-3 font-bold text-hijau-700 hover:text-hijau-900"><x-icon name="edit" :size="16" /> Ubah</a></td>
            </tr>
        @endforeach
    </x-admin.table>
@endsection
