<?php

namespace Database\Factories;

use App\Enums\RegulationType;
use App\Models\Regulation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Regulation>
 */
class RegulationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(5),
            'type' => fake()->randomElement(RegulationType::cases()),
            'number' => (string) fake()->numberBetween(1, 99),
            'year' => fake()->numberBetween(2009, 2026),
        ];
    }
}
