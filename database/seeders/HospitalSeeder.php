<?php

namespace Database\Seeders;

use App\Models\Hospital;
use App\Models\Region;
use Illuminate\Database\Seeder;

class HospitalSeeder extends Seeder
{
    public function run(): void
    {
        $regions = Region::pluck('id', 'slug');
        $hospitals = require __DIR__.'/data/hospitals.php';

        foreach ($hospitals as $row) {
            Hospital::updateOrCreate(
                ['slug' => $row['slug']],
                [
                    'region_id' => $regions[$row['region']] ?? throw new \RuntimeException("Region {$row['region']} belum di-seed."),
                    'name' => $row['name'],
                    'type' => $row['type'],
                    'website_url' => $row['website_url'],
                    'address' => $row['address'],
                    'phone' => $row['phone'],
                    'email' => $row['email'],
                    'director_name' => $row['director_name'],
                    // URL logo asli di situs RS. Jalankan `php artisan hospitals:fetch-logos`
                    // untuk menyalinnya ke storage (mengisi logo_path).
                    'logo_url' => $row['logo_source_url'],
                    'sort_order' => $row['sort_order'],
                    'is_active' => true,
                    'scrape_enabled' => $row['scrape_enabled'],
                    'excerpt_only' => true,
                    'notes' => $row['notes'],
                ],
            );
        }
    }
}
