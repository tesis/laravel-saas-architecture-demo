<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Harvest */
class HarvestResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'unit' => $this->unit(),
            'quantity' => $this->quantity,
            'weight_kg' => $this->weight_kg,
            'harvested_at' => $this->harvested_at?->toDateString(),
            'notes' => $this->notes,
        ];
    }
}
