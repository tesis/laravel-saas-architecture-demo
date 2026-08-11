<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\GardenPlanting */
class PlantingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'plant' => [
                'id' => $this->plant->id,
                'name' => $this->plant->name,
                'default_harvest_type' => $this->plant->default_harvest_type,
            ],
            'location_note' => $this->location_note,
            'quantity' => $this->quantity,
            'status' => $this->status,
            'outcome' => $this->outcome,
            'planted_at' => $this->planted_at?->toDateString(),
            'ended_at' => $this->ended_at?->toDateString(),
            'harvests' => HarvestResource::collection($this->whenLoaded('harvests')),
        ];
    }
}
