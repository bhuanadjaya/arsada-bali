<?php

namespace Database\Seeders;

use App\Enums\RegionType;
use App\Models\Region;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class RegionSeeder extends Seeder
{
    /** Provinsi Bali + 9 kabupaten/kota (pemda pemilik RS anggota). */
    public const REGIONS = [
        ['Provinsi Bali', RegionType::Province],
        ['Kota Denpasar', RegionType::City],
        ['Kab. Badung', RegionType::Regency],
        ['Kab. Bangli', RegionType::Regency],
        ['Kab. Buleleng', RegionType::Regency],
        ['Kab. Gianyar', RegionType::Regency],
        ['Kab. Jembrana', RegionType::Regency],
        ['Kab. Karangasem', RegionType::Regency],
        ['Kab. Klungkung', RegionType::Regency],
        ['Kab. Tabanan', RegionType::Regency],
    ];

    public function run(): void
    {
        foreach (self::REGIONS as [$name, $type]) {
            Region::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'type' => $type],
            );
        }
    }
}
