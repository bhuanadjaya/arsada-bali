@extends('layouts.admin')

@section('title', $regulation->exists ? 'Ubah dokumen' : 'Tambah dokumen')

@section('content')
    <x-admin.page-title :title="$regulation->exists ? 'Ubah dokumen' : 'Tambah dokumen'" />

    <form method="POST" action="{{ $regulation->exists ? route('admin.regulations.update', $regulation) : route('admin.regulations.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @if ($regulation->exists) @method('PUT') @endif

        <div class="p-6 rounded-2xl bg-white border border-black/5 grid gap-5 sm:grid-cols-2">
            <x-admin.input name="title" label="Judul" :value="$regulation->title" required class="sm:col-span-2" />
            <x-admin.select name="type" label="Jenis" :options="collect($types)->mapWithKeys(fn ($t) => [$t->value => $t->label()])" :value="$regulation->type" required />
            <x-admin.input name="number" label="Nomor" :value="$regulation->number" />
            <x-admin.input name="year" label="Tahun" type="number" min="1945" :value="$regulation->year" />
            <div class="sm:col-span-2">
                @if ($regulation->file_path)
                    <p class="text-sm mb-2">Berkas saat ini: <a href="{{ route('regulations.download', $regulation) }}" class="font-bold text-hijau-700 underline">unduh PDF</a></p>
                    <x-admin.checkbox name="remove_file" label="Hapus berkas" />
                @endif
                <x-admin.input name="file" label="Berkas PDF" type="file" accept="application/pdf" hint="Maks. 20 MB." />
            </div>
        </div>

        <div class="flex flex-wrap gap-3">
            <button type="submit" class="btn-primary">Simpan</button>
            <a href="{{ route('admin.regulations.index') }}" class="btn-secondary">Kembali</a>
        </div>
    </form>

    @if ($regulation->exists)
        <x-admin.delete-button :action="route('admin.regulations.destroy', $regulation)" class="mt-10" label="Hapus dokumen" />
    @endif
@endsection
