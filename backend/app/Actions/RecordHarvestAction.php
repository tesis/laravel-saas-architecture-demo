<?php

namespace App\Actions;

use App\DTO\HarvestData;
use App\Enums\PlantingOutcome;
use App\Models\GardenPlanting;
use App\Models\Harvest;
use App\Services\PlantLifecycleService;
use Illuminate\Support\Facades\DB;

class RecordHarvestAction
{
    public function __construct(
        private readonly PlantLifecycleService $lifecycle,
    ) {}

    public function execute(GardenPlanting $planting, HarvestData $data): Harvest
    {
        $this->lifecycle->assertCanRecordHarvest($planting);

        return DB::transaction(function () use ($planting, $data) {
            $harvest = $planting->harvests()->create([
                ...$data->quantity->toArray(),
                'harvested_at' => $data->harvestedAt,
                'notes' => $data->notes,
            ]);

            if ($this->lifecycle->shouldEndAfterHarvest($planting)) {
                $this->lifecycle->end($planting, PlantingOutcome::Harvested, $data->harvestedAt);
            }

            return $harvest;
        });
    }
}
