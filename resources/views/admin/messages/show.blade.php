@extends('layouts.admin')

@section('title', 'Pesan dari '.$message->name)

@section('content')
    <x-admin.page-title title="Pesan kontak">
        <a href="{{ route('admin.messages.index') }}" class="btn-secondary"><x-icon name="arrow-left" :size="16" /> Kembali</a>
    </x-admin.page-title>

    <div class="p-6 sm:p-8 rounded-2xl bg-white border border-black/5">
        <dl class="grid gap-3 sm:grid-cols-2 text-sm">
            <div><dt class="text-tinta/60">Nama</dt><dd class="font-semibold">{{ $message->name }}</dd></div>
            <div><dt class="text-tinta/60">Email</dt><dd class="font-semibold"><a href="mailto:{{ $message->email }}" class="text-hijau-700 underline">{{ $message->email }}</a></dd></div>
            <div><dt class="text-tinta/60">Instansi</dt><dd class="font-semibold">{{ $message->institution ?? '—' }}</dd></div>
            <div><dt class="text-tinta/60">Diterima</dt><dd class="font-semibold">{{ format_datetime($message->created_at) }}</dd></div>
        </dl>
        <div class="mt-6 pt-6 border-t border-black/5 whitespace-pre-line leading-relaxed">{{ $message->message }}</div>
    </div>

    <x-admin.delete-button :action="route('admin.messages.destroy', $message)" class="mt-6" label="Hapus pesan" />
@endsection
