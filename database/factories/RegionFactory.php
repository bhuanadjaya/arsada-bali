<?php

namespace Database\Factories;

use App\Enums\RegionType;
use App\Models\Region;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Region>
 */
class RegionFactory extends Factory
{
    public function definition(): array
    {
        $name = 'Kab. '.fake()->unique()->city();

        return [
            'name' => $name,
            'type' => RegionType::Regency,
            'slug' => Str::slug($name),
        ];
    }
}
