<?php

namespace App\Actions;

use App\DTO\PlantingData;
use App\Enums\PlantingStatus;
use App\Models\GardenPlanting;

class CreatePlantingAction
{
    public function execute(PlantingData $data): GardenPlanting
    {
        return GardenPlanting::create([
            'user_id' => $data->userId,
            'plant_id' => $data->plantId,
            'location_note' => $data->locationNote,
            'quantity' => $data->quantity,
            'planted_at' => $data->plantedAt,
            'status' => PlantingStatus::Active,
        ]);
    }
}
