@extends('layouts.admin')

@section('title', $event->exists ? 'Ubah kegiatan' : 'Tambah kegiatan')

@section('content')
    <x-admin.page-title :title="$event->exists ? 'Ubah kegiatan' : 'Tambah kegiatan'" />

    <form method="POST" action="{{ $event->exists ? route('admin.events.update', $event) : route('admin.events.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @if ($event->exists) @method('PUT') @endif

        <div class="p-6 rounded-2xl bg-white border border-black/5 grid gap-5 sm:grid-cols-2">
            <x-admin.input name="title" label="Judul" :value="$event->title" required class="sm:col-span-2" />
            <x-admin.input name="starts_at" label="Mulai (WITA)" type="datetime-local" :value="$event->starts_at?->format('Y-m-d\TH:i')" required />
            <x-admin.input name="ends_at" label="Selesai (WITA)" type="datetime-local" :value="$event->ends_at?->format('Y-m-d\TH:i')" />
            <x-admin.input name="location" label="Lokasi" :value="$event->location" />
            <x-admin.select name="status" label="Status" :options="collect($statuses)->mapWithKeys(fn ($s) => [$s->value => $s->label()])" :value="$event->status" required />
            <x-admin.input name="description" label="Deskripsi" type="textarea" rows="6" :value="$event->description" class="sm:col-span-2" />
            <div class="sm:col-span-2">
                @if ($event->cover_url)
                    <img src="{{ $event->cover_url }}" alt="Sampul saat ini" class="w-full max-w-sm aspect-[16/9] object-cover rounded-xl mb-2">
                    <x-admin.checkbox name="remove_cover" label="Hapus gambar sampul" />
                @endif
                <x-admin.input name="cover" label="Gambar sampul" type="file" accept="image/jpeg,image/png,image/webp" hint="Maks. 4 MB." />
            </div>
        </div>

        <div class="flex flex-wrap gap-3">
            <button type="submit" class="btn-primary">Simpan</button>
            <a href="{{ route('admin.events.index') }}" class="btn-secondary">Kembali</a>
        </div>
    </form>

    @if ($event->exists)
        <x-admin.delete-button :action="route('admin.events.destroy', $event)" class="mt-10" label="Hapus kegiatan" />
    @endif
@endsection
