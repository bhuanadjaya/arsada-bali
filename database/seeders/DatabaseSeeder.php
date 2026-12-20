<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RegionSeeder::class,
            HospitalSeeder::class,
            CategorySeeder::class,
            BoardSeeder::class,
            EventSeeder::class,
            RegulationSeeder::class,
            AdminUserSeeder::class,
            HospitalArticleSeeder::class,
        ]);
    }
}
