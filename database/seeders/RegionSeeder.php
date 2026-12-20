<?php

namespace Database\Seeders;

use App\Models\Region;
use Illuminate\Database\Seeder;

class RegionSeeder extends Seeder
{
    public function run(): void
    {
        $regions = [
            ['slug' => 'provinsi-bali', 'name' => 'Provinsi Bali', 'type' => 'province'],
            ['slug' => 'kota-denpasar', 'name' => 'Kota Denpasar', 'type' => 'city'],
            ['slug' => 'kabupaten-badung', 'name' => 'Kabupaten Badung', 'type' => 'regency'],
            ['slug' => 'kabupaten-bangli', 'name' => 'Kabupaten Bangli', 'type' => 'regency'],
            ['slug' => 'kabupaten-buleleng', 'name' => 'Kabupaten Buleleng', 'type' => 'regency'],
            ['slug' => 'kabupaten-gianyar', 'name' => 'Kabupaten Gianyar', 'type' => 'regency'],
            ['slug' => 'kabupaten-jembrana', 'name' => 'Kabupaten Jembrana', 'type' => 'regency'],
            ['slug' => 'kabupaten-karangasem', 'name' => 'Kabupaten Karangasem', 'type' => 'regency'],
            ['slug' => 'kabupaten-klungkung', 'name' => 'Kabupaten Klungkung', 'type' => 'regency'],
            ['slug' => 'kabupaten-tabanan', 'name' => 'Kabupaten Tabanan', 'type' => 'regency'],
        ];

        foreach ($regions as $region) {
            Region::updateOrCreate(['slug' => $region['slug']], $region);
        }
    }
}
