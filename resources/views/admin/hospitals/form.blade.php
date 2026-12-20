@extends('layouts.admin')

@section('title', $hospital->exists ? $hospital->name : 'Tambah RS')

@section('content')
    <x-admin.page-title :title="$hospital->exists ? $hospital->name : 'Tambah rumah sakit'">
        @if ($hospital->exists)
            <a href="{{ route('hospitals.show', $hospital) }}" target="_blank" rel="noopener" class="btn-secondary"><x-icon name="eye" :size="16" /> Lihat</a>
        @endif
    </x-admin.page-title>

    <form method="POST" action="{{ $hospital->exists ? route('admin.hospitals.update', $hospital) : route('admin.hospitals.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @if ($hospital->exists) @method('PUT') @endif

        <div class="p-6 rounded-2xl bg-white border border-black/5 grid gap-5 sm:grid-cols-2">
            <x-admin.input name="name" label="Nama" :value="$hospital->name" required class="sm:col-span-2" />
            <x-admin.input name="slug" label="Slug" :value="$hospital->slug" hint="Dipakai di URL dan oleh scraper (hospital_slug). Kosongkan untuk dibuat otomatis." />
            <x-admin.input name="short_name" label="Nama singkat" :value="$hospital->short_name" hint="Opsional, untuk badge sumber berita." />
            <x-admin.select name="type" label="Jenis" :options="collect($types)->mapWithKeys(fn ($t) => [$t->value => $t->label()])" :value="$hospital->type" required />
            <x-admin.select name="region_id" label="Wilayah" :options="$regions->pluck('name', 'id')" :value="$hospital->region_id" required />
            <x-admin.input name="director_name" label="Nama direktur" :value="$hospital->director_name" />
            <x-admin.input name="website_url" label="URL situs resmi" type="url" :value="$hospital->website_url" placeholder="https://…" hint="Host URL ini dipakai untuk memverifikasi berita dari scraper." />
            <x-admin.input name="address" label="Alamat" :value="$hospital->address" class="sm:col-span-2" />
            <x-admin.input name="phone" label="Telepon" :value="$hospital->phone" />
            <x-admin.input name="email" label="Email" type="email" :value="$hospital->email" />
            <x-admin.input name="sort_order" label="Urutan" type="number" min="0" :value="$hospital->sort_order" required />
            <div class="sm:col-span-2">
                @if ($hospital->logo_src)
                    <img src="{{ $hospital->logo_src }}" alt="Logo saat ini" class="h-16 w-auto mb-2">
                    <p class="text-xs text-tinta/60 mb-2">{{ $hospital->logo_path ? 'Salinan lokal' : 'Dimuat dari situs RS' }}</p>
                    <x-admin.checkbox name="remove_logo" label="Hapus logo" />
                @endif
                <x-admin.input name="logo" label="Unggah logo" type="file" accept="image/*" hint="PNG/JPG/WebP/SVG, maks. 2 MB. Mengisi salinan lokal (diutamakan)." />
                <x-admin.input name="logo_url" label="URL logo di situs RS" type="url" :value="$hospital->logo_url" placeholder="https://…" hint="Dipakai bila belum ada salinan lokal. Jalankan php artisan hospitals:fetch-logos untuk menyalinnya." class="mt-4" />
            </div>
            <x-admin.input name="notes" label="Catatan internal" type="textarea" rows="3" :value="$hospital->notes" hint="Hanya terlihat di panel admin, mis. sumber data atau data yang belum lengkap." class="sm:col-span-2" />
            <x-admin.checkbox name="is_active" label="Tampilkan di situs" :checked="$hospital->is_active" class="sm:col-span-2" />
        </div>

        <fieldset class="p-6 rounded-2xl bg-white border border-black/5 grid gap-5 sm:grid-cols-2">
            <legend class="sr-only">Sumber berita</legend>
            <h2 class="font-bold sm:col-span-2">Sumber berita (scraper)</h2>
            <x-admin.checkbox name="scrape_enabled" label="Terima berita dari scraper" :checked="$hospital->scrape_enabled" hint="Bila mati, item untuk RS ini ditolak oleh API ingest." class="sm:col-span-2" />
            <x-admin.checkbox name="excerpt_only" label="Simpan ringkasan saja" :checked="$hospital->excerpt_only" hint="Isi lengkap tidak disimpan; pembaca diarahkan ke situs RS." />
            <x-admin.input name="max_excerpt_chars" label="Panjang ringkasan maksimal (karakter)" type="number" min="100" max="5000" :value="$hospital->max_excerpt_chars" required />
            <x-admin.checkbox name="download_covers" label="Unduh gambar sampul ke server" :checked="$hospital->download_covers" hint="Bila mati, gambar ditampilkan langsung dari URL situs RS." class="sm:col-span-2" />
            @if ($hospital->last_ingested_at)
                <p class="text-sm text-tinta/60 sm:col-span-2">Ingest terakhir: {{ format_datetime($hospital->last_ingested_at) }}</p>
            @endif
        </fieldset>

        <div class="flex flex-wrap gap-3">
            <button type="submit" class="btn-primary">Simpan</button>
            <a href="{{ route('admin.hospitals.index') }}" class="btn-secondary">Kembali</a>
        </div>
    </form>
@endsection
