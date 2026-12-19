@extends('layouts.admin')

@section('title', 'Pengurus '.$period->name)

@php
    $kindOptions = collect($kinds)->mapWithKeys(fn ($k) => [$k->value => $k->label()]);
    $positionOptions = collect($positions)->mapWithKeys(fn ($p) => [$p->value => $p->label()]);
@endphp

@section('content')
    <x-admin.page-title :title="'Pengurus periode '.$period->name" subtitle="Ubah hanya berdasarkan SK/sumber resmi.">
        <a href="{{ route('admin.board.periods.index') }}" class="btn-secondary"><x-icon name="arrow-left" :size="16" /> Semua periode</a>
    </x-admin.page-title>

    <form method="POST" action="{{ route('admin.board.periods.update', $period) }}" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')
        @include('admin.board._period-fields')
        <button type="submit" class="btn-primary">Simpan periode</button>
    </form>

    <h2 class="mt-12 text-lg font-extrabold">Bidang &amp; anggota</h2>

    <div class="mt-4 space-y-6">
        @foreach ($period->divisions as $division)
            <section class="p-6 rounded-2xl bg-white border border-black/5" x-data="{ edit: false, add: false }">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <p class="text-xs font-bold text-merah-600">{{ $division->kind->label() }} · urutan {{ $division->sort_order }}</p>
                        <h3 class="font-display text-xl">{{ $division->name }}</h3>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <button type="button" class="btn-secondary" @click="edit = !edit" :aria-expanded="edit.toString()">Ubah bidang</button>
                        <x-admin.delete-button :action="route('admin.board.divisions.destroy', $division)" label="Hapus" confirm="Hapus bidang ini beserta seluruh anggotanya?" />
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.board.divisions.update', $division) }}" class="mt-4 grid gap-4 sm:grid-cols-3 items-end" x-show="edit" x-cloak>
                    @csrf
                    @method('PUT')
                    <div class="sm:col-span-3">
                        <label class="field-label" for="division-name-{{ $division->id }}">Nama</label>
                        <input id="division-name-{{ $division->id }}" name="name" value="{{ $division->name }}" required class="field-input">
                    </div>
                    <div>
                        <label class="field-label" for="division-kind-{{ $division->id }}">Jenis</label>
                        <select id="division-kind-{{ $division->id }}" name="kind" class="field-input">
                            @foreach ($kindOptions as $value => $label)<option value="{{ $value }}" @selected($division->kind->value === $value)>{{ $label }}</option>@endforeach
                        </select>
                    </div>
                    <div>
                        <label class="field-label" for="division-sort-{{ $division->id }}">Urutan</label>
                        <input id="division-sort-{{ $division->id }}" name="sort_order" type="number" min="0" value="{{ $division->sort_order }}" class="field-input">
                    </div>
                    <button type="submit" class="btn-primary">Simpan bidang</button>
                </form>

                <ul class="mt-4 divide-y divide-black/5 border-t border-black/5">
                    @forelse ($division->members as $member)
                        <li class="py-2 flex flex-wrap items-center justify-between gap-2">
                            <span><span class="text-xs font-bold uppercase tracking-[.1em] text-tinta/60 mr-2">{{ $member->position->label() }}</span>{{ $member->name }}</span>
                            <a href="{{ route('admin.board.members.edit', $member) }}" class="inline-flex items-center gap-1 h-11 px-3 text-sm font-bold text-hijau-700 hover:text-hijau-900"><x-icon name="edit" :size="14" /> Ubah</a>
                        </li>
                    @empty
                        <li class="py-3 text-tinta/60 text-sm">Belum ada anggota.</li>
                    @endforelse
                </ul>

                <button type="button" class="mt-3 inline-flex items-center gap-1 h-11 text-sm font-bold text-hijau-700" @click="add = !add" :aria-expanded="add.toString()"><x-icon name="plus" :size="14" /> Tambah anggota</button>
                <form method="POST" action="{{ route('admin.board.members.store', $division) }}" enctype="multipart/form-data" class="mt-2 grid gap-4 sm:grid-cols-4 items-end" x-show="add" x-cloak>
                    @csrf
                    <div class="sm:col-span-2">
                        <label class="field-label" for="member-name-{{ $division->id }}">Nama</label>
                        <input id="member-name-{{ $division->id }}" name="name" required class="field-input">
                    </div>
                    <div>
                        <label class="field-label" for="member-position-{{ $division->id }}">Jabatan</label>
                        <select id="member-position-{{ $division->id }}" name="position" class="field-input">
                            @foreach ($positionOptions as $value => $label)<option value="{{ $value }}">{{ $label }}</option>@endforeach
                        </select>
                    </div>
                    <div>
                        <label class="field-label" for="member-sort-{{ $division->id }}">Urutan</label>
                        <input id="member-sort-{{ $division->id }}" name="sort_order" type="number" min="0" value="{{ $division->members->count() }}" class="field-input">
                    </div>
                    <button type="submit" class="btn-primary sm:col-span-4 justify-self-start">Tambah</button>
                </form>
            </section>
        @endforeach
    </div>

    <section class="mt-8 p-6 rounded-2xl bg-white border border-dashed border-hijau-600/40">
        <h3 class="font-bold">Tambah bidang / kelompok</h3>
        <form method="POST" action="{{ route('admin.board.divisions.store', $period) }}" class="mt-4 grid gap-4 sm:grid-cols-4 items-end">
            @csrf
            <x-admin.input name="name" label="Nama" class="sm:col-span-2" required />
            <x-admin.select name="kind" label="Jenis" :options="$kindOptions" value="division" />
            <x-admin.input name="sort_order" label="Urutan" type="number" min="0" :value="$period->divisions->max('sort_order') + 1" />
            <button type="submit" class="btn-primary sm:col-span-4 justify-self-start">Tambah bidang</button>
        </form>
    </section>

    @unless ($period->is_current)
        <x-admin.delete-button :action="route('admin.board.periods.destroy', $period)" class="mt-10" label="Hapus periode" confirm="Hapus periode ini beserta seluruh bidang dan anggotanya?" />
    @endunless
@endsection
