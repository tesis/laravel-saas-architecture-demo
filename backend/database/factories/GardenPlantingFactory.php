<?php

namespace Database\Factories;

use App\Enums\PlantingStatus;
use App\Models\Plant;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<\App\Models\GardenPlanting> */
class GardenPlantingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'plant_id' => Plant::factory(),
            'location_note' => $this->faker->optional()->sentence(3),
            'quantity' => $this->faker->numberBetween(1, 12),
            'planted_at' => $this->faker->dateTimeBetween('-3 months', 'now')->format('Y-m-d'),
            'status' => PlantingStatus::Active,
        ];
    }

    public function ended(): static
    {
        return $this->state(fn () => [
            'status' => PlantingStatus::Ended,
            'ended_at' => now()->format('Y-m-d'),
            'outcome' => \App\Enums\PlantingOutcome::Harvested,
        ]);
    }
}
