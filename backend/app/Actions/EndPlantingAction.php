<?php

namespace App\Actions;

use App\Enums\PlantingOutcome;
use App\Models\GardenPlanting;
use App\Services\PlantLifecycleService;

class EndPlantingAction
{
    public function __construct(
        private readonly PlantLifecycleService $lifecycle,
    ) {}

    public function execute(GardenPlanting $planting, PlantingOutcome $outcome, string $endedAt): GardenPlanting
    {
        $this->lifecycle->assertCanEnd($planting);

        return $this->lifecycle->end($planting, $outcome, $endedAt);
    }
}
