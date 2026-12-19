<?php

namespace Database\Seeders;

use App\Enums\RegulationType;
use App\Models\Regulation;
use Illuminate\Database\Seeder;

class RegulationSeeder extends Seeder
{
    public function run(): void
    {
        // Berkas PDF diunggah admin; sampai itu tombol unduh disembunyikan.
        Regulation::updateOrCreate(['number' => '47/ARSADA/Peng.Org/XI/2026'], [
            'title' => 'SK Susunan Pengurus Wilayah ARSADA Provinsi Bali 2026–2030',
            'type' => RegulationType::DokumenArsada,
            'year' => 2026,
        ]);
    }
}
