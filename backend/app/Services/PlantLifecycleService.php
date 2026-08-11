<?php

namespace App\Services;

use App\Enums\HarvestType;
use App\Enums\PlantingOutcome;
use App\Enums\PlantingStatus;
use App\Exceptions\PlantingAlreadyEndedException;
use App\Models\GardenPlanting;

/**
 * Domain rules for what state a planting is allowed to move into next.
 * Deliberately pure/DB-touching-only-via-the-model-it's-given — no queries
 * of its own — so the rules stay easy to unit test in isolation from
 * controllers/actions. See docs/decisions.md.
 */
class PlantLifecycleService
{
    public function assertCanRecordHarvest(GardenPlanting $planting): void
    {
        if (! $planting->isActive()) {
            throw PlantingAlreadyEndedException::forPlanting($planting->id);
        }
    }

    public function assertCanEnd(GardenPlanting $planting): void
    {
        if (! $planting->isActive()) {
            throw PlantingAlreadyEndedException::forPlanting($planting->id);
        }
    }

    /**
     * A single-harvest crop (or one with no harvest type set) closes out on
     * the one recorded harvest. A continuous/cut-and-come-again crop stays
     * active for further harvests instead.
     */
    public function shouldEndAfterHarvest(GardenPlanting $planting): bool
    {
        $harvestType = $planting->plant?->default_harvest_type;

        return $harvestType === null || $harvestType === HarvestType::Single;
    }

    public function end(GardenPlanting $planting, PlantingOutcome $outcome, string $endedAt): GardenPlanting
    {
        $planting->update([
            'status' => PlantingStatus::Ended,
            'outcome' => $outcome,
            'ended_at' => $endedAt,
        ]);

        return $planting;
    }
}
