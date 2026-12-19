<div class="p-6 rounded-2xl bg-white border border-black/5 grid gap-5 sm:grid-cols-2">
    <x-admin.input name="name" label="Nama periode" :value="$period->name" placeholder="2026–2030" required />
    <x-admin.input name="decree_number" label="Nomor SK" :value="$period->decree_number" />
    <x-admin.input name="decree_date" label="Tanggal SK" type="date" :value="$period->decree_date?->format('Y-m-d')" />
    <div>
        <x-admin.input name="decree_file" label="Berkas SK (PDF)" type="file" accept="application/pdf" hint="Maks. 20 MB. Tampil sebagai tombol Unduh SK di halaman Profil." />
        @if ($period->decree_file_url)
            <p class="mt-1 text-sm"><a href="{{ $period->decree_file_url }}" class="font-bold text-hijau-700 underline">Berkas saat ini</a></p>
        @endif
    </div>
    <x-admin.checkbox name="is_current" label="Periode yang sedang berjalan" :checked="$period->is_current" hint="Ditampilkan di halaman Profil, Pengurus, dan Beranda." class="sm:col-span-2" />
</div>
