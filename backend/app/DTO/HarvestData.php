<?php

namespace App\DTO;

use App\ValueObjects\HarvestQuantity;
use Illuminate\Foundation\Http\FormRequest;

final class HarvestData
{
    public function __construct(
        public readonly HarvestQuantity $quantity,
        public readonly string $harvestedAt,
        public readonly ?string $notes,
    ) {}

    public static function fromRequest(FormRequest $request): self
    {
        return new self(
            quantity: HarvestQuantity::fromArray([
                'quantity' => $request->validated('quantity'),
                'weight_kg' => $request->validated('weight_kg'),
            ]),
            harvestedAt: $request->validated('harvested_at'),
            notes: $request->validated('notes'),
        );
    }
}
