@extends('layouts.admin')

@section('title', 'Ubah anggota pengurus')

@section('content')
    <x-admin.page-title title="Ubah anggota pengurus" :subtitle="$member->division->name.' · periode '.$member->division->period->name" />

    <form method="POST" action="{{ route('admin.board.members.update', $member) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')
        <div class="p-6 rounded-2xl bg-white border border-black/5 grid gap-5 sm:grid-cols-2">
            <x-admin.input name="name" label="Nama & gelar" :value="$member->name" required class="sm:col-span-2" />
            <x-admin.select name="position" label="Jabatan" :options="collect($positions)->mapWithKeys(fn ($p) => [$p->value => $p->label()])" :value="$member->position" required />
            <x-admin.input name="sort_order" label="Urutan" type="number" min="0" :value="$member->sort_order" required />
            <div class="sm:col-span-2">
                @if ($member->photo_url)
                    <img src="{{ $member->photo_url }}" alt="Foto saat ini" class="h-24 w-24 rounded-full object-cover mb-2">
                    <x-admin.checkbox name="remove_photo" label="Hapus foto" />
                @endif
                <x-admin.input name="photo" label="Foto" type="file" accept="image/jpeg,image/png,image/webp" hint="Maks. 2 MB, rasio persegi disarankan." />
            </div>
        </div>
        <div class="flex flex-wrap gap-3">
            <button type="submit" class="btn-primary">Simpan</button>
            <a href="{{ route('admin.board.periods.edit', $member->division->board_period_id) }}" class="btn-secondary">Kembali</a>
        </div>
    </form>

    <x-admin.delete-button :action="route('admin.board.members.destroy', $member)" class="mt-10" label="Hapus anggota" />
@endsection
