<?php

namespace App\DTO;

use Illuminate\Foundation\Http\FormRequest;

/**
 * The validated shape an Action needs to create a planting, decoupled from
 * the HTTP request that produced it — see docs/decisions.md.
 */
final class PlantingData
{
    public function __construct(
        public readonly int $userId,
        public readonly int $plantId,
        public readonly ?string $locationNote,
        public readonly ?int $quantity,
        public readonly ?string $plantedAt,
    ) {}

    public static function fromRequest(FormRequest $request): self
    {
        return new self(
            userId: $request->user()->id,
            plantId: (int) $request->validated('plant_id'),
            locationNote: $request->validated('location_note'),
            quantity: $request->validated('quantity') !== null ? (int) $request->validated('quantity') : null,
            plantedAt: $request->validated('planted_at'),
        );
    }
}
