<?php

namespace Database\Seeders;

use App\Enums\EventStatus;
use App\Models\Event;
use Illuminate\Database\Seeder;

/** Kegiatan yang sudah terjadi dan tercatat di SK. Jadwal Rapat Pleno & pelantikan belum ada. */
class EventSeeder extends Seeder
{
    public function run(): void
    {
        Event::updateOrCreate(['slug' => 'musyawarah-wilayah-arsada-bali-2026'], [
            'title' => 'Musyawarah Wilayah ARSADA Provinsi Bali',
            'description' => 'Pemilihan Ketua Pengurus Wilayah periode 2026–2030 (SK Muswil No. 07/SK/MUSWIL-ARSADA-BALI/X/2026).',
            'starts_at' => '2026-10-21 00:00:00',
            'status' => EventStatus::Done,
        ]);

        Event::updateOrCreate(['slug' => 'penetapan-sk-pengurus-wilayah-2026-2030'], [
            'title' => 'Penetapan SK Pengurus Wilayah',
            'description' => 'Penetapan susunan Pengurus Wilayah ARSADA Provinsi Bali periode 2026–2030 dengan SK PP ARSADA No. 47/ARSADA/Peng.Org/XI/2026.',
            'starts_at' => '2026-11-17 00:00:00',
            'status' => EventStatus::Done,
        ]);
    }
}
