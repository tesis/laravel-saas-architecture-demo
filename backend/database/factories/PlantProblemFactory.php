<?php

namespace Database\Factories;

use App\Enums\PlantProblemStatus;
use App\Models\GardenPlanting;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<\App\Models\PlantProblem> */
class PlantProblemFactory extends Factory
{
    public function definition(): array
    {
        return [
            'garden_planting_id' => GardenPlanting::factory(),
            'image_path' => 'plant-problems/'.$this->faker->uuid().'.jpg',
            'status' => PlantProblemStatus::Pending,
        ];
    }

    public function diagnosed(): static
    {
        return $this->state([
            'status' => PlantProblemStatus::Diagnosed,
            'provider_name' => 'fake',
            'provider_suggestions' => [
                ['type' => 'pest', 'label' => 'Aphid infestation', 'confidence' => 0.82],
                ['type' => 'disease', 'label' => 'Powdery mildew', 'confidence' => 0.41],
                ['type' => 'nutrient_deficiency', 'label' => 'Nitrogen deficiency', 'confidence' => 0.2],
            ],
        ]);
    }

    public function lowConfidence(): static
    {
        return $this->state([
            'status' => PlantProblemStatus::Diagnosed,
            'provider_name' => 'fake',
            'provider_suggestions' => [
                ['type' => 'unknown', 'label' => 'Unclear symptoms', 'confidence' => 0.3],
                ['type' => 'pest', 'label' => 'Possible aphids', 'confidence' => 0.22],
                ['type' => 'disease', 'label' => 'Possible mildew', 'confidence' => 0.11],
            ],
        ]);
    }

    public function failed(): static
    {
        return $this->state(['status' => PlantProblemStatus::Failed]);
    }
}
