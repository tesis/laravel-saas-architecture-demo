<?php

namespace Database\Factories;

use App\Models\GardenPlanting;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<\App\Models\Harvest> */
class HarvestFactory extends Factory
{
    public function definition(): array
    {
        return [
            'garden_planting_id' => GardenPlanting::factory(),
            'harvested_at' => $this->faker->dateTimeBetween('-1 month', 'now')->format('Y-m-d'),
            'quantity' => $this->faker->numberBetween(1, 20),
            'weight_kg' => null,
            'notes' => $this->faker->optional()->sentence(),
        ];
    }

    public function byWeight(float $weightKg): static
    {
        return $this->state(['quantity' => null, 'weight_kg' => $weightKg]);
    }
}
