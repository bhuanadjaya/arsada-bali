<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            Category::ARSADA => 'Berita ARSADA',
            Category::HOSPITAL => 'Berita RS Anggota',
            'opini' => 'Opini',
            'pengumuman' => 'Pengumuman',
        ] as $slug => $name) {
            Category::updateOrCreate(['slug' => $slug], ['name' => $name]);
        }
    }
}
