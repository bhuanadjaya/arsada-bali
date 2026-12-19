<?php

namespace Database\Factories;

use App\Enums\HospitalType;
use App\Models\Hospital;
use App\Models\Region;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Hospital>
 */
class HospitalFactory extends Factory
{
    public function definition(): array
    {
        $name = 'RSUD '.fake()->unique()->lastName();

        return [
            'region_id' => Region::factory(),
            'name' => $name,
            'slug' => Str::slug($name),
            'type' => HospitalType::Rsud,
            'website_url' => 'https://'.Str::slug($name).'.example.go.id',
            'sort_order' => fake()->numberBetween(1, 50),
            'is_active' => true,
            'scrape_enabled' => false,
            'excerpt_only' => true,
            'max_excerpt_chars' => 400,
            'download_covers' => false,
        ];
    }

    public function scrapable(): static
    {
        return $this->state(fn () => ['scrape_enabled' => true]);
    }
}
