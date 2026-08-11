<?php

namespace Database\Factories;

use App\Enums\HarvestType;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<\App\Models\Plant> */
class PlantFactory extends Factory
{
    public function definition(): array
    {
        $name = $this->faker->unique()->randomElement([
            'Tomato', 'Cucumber', 'Lettuce', 'Carrot', 'Basil', 'Zucchini', 'Radish', 'Kale',
        ]).' '.$this->faker->unique()->word();

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'default_harvest_type' => $this->faker->randomElement(HarvestType::cases()),
        ];
    }

    public function singleHarvest(): static
    {
        return $this->state(['default_harvest_type' => HarvestType::Single]);
    }

    public function continuousHarvest(): static
    {
        return $this->state(['default_harvest_type' => HarvestType::Continuous]);
    }
}
