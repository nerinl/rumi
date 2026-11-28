<?php

namespace Database\Factories;

use App\Models\Neighborhood;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Neighborhood>
 */
class NeighborhoodFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $rentMin = fake()->numberBetween(20, 50) * 100;

        return [
            'name' => 'Colonia '.fake()->unique()->lastName(),
            'rent_min' => $rentMin,
            'rent_max' => $rentMin + fake()->numberBetween(15, 30) * 100,
            'reference' => null,
        ];
    }
}
