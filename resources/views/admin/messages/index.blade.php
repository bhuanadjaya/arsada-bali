@extends('layouts.admin')

@section('title', 'Pesan kontak')

@section('content')
    <x-admin.page-title title="Pesan kontak" subtitle="Pesan dari formulir halaman Kontak." />

    <x-admin.table>
        <x-slot:head><th class="p-4">Pengirim</th><th class="p-4">Instansi</th><th class="p-4">Pesan</th><th class="p-4">Diterima</th></x-slot:head>
        @forelse ($messages as $message)
            <tr class="{{ $message->isRead() ? '' : 'bg-hijau-50/40' }}">
                <td class="p-4">
                    <a href="{{ route('admin.messages.show', $message) }}" class="{{ $message->isRead() ? 'font-semibold' : 'font-extrabold' }} hover:text-hijau-700">{{ $message->name }}</a>
                    @unless ($message->isRead())<span class="ml-1 text-xs font-bold px-2 py-0.5 rounded-full bg-merah-50 text-merah-700">Baru</span>@endunless
                    <span class="block text-xs text-tinta/60">{{ $message->email }}</span>
                </td>
                <td class="p-4">{{ $message->institution ?? '—' }}</td>
                <td class="p-4 max-w-[320px] text-tinta/75">{{ \Illuminate\Support\Str::limit($message->message, 90) }}</td>
                <td class="p-4 whitespace-nowrap">{{ format_datetime($message->created_at) }}</td>
            </tr>
        @empty
            <tr><td colspan="4" class="p-6 text-tinta/60">Belum ada pesan.</td></tr>
        @endforelse
    </x-admin.table>
    {{ $messages->links() }}
@endsection
