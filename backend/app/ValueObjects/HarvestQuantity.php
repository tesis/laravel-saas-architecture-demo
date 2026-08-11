<?php

namespace App\ValueObjects;

use App\Enums\HarvestUnit;
use InvalidArgumentException;

/**
 * A harvested amount is always one unit or the other, never both — this
 * exists so "must be positive" and "exactly one unit set" are enforced once,
 * at construction, instead of re-checked at every call site that touches a
 * harvest quantity.
 */
final class HarvestQuantity
{
    private function __construct(
        public readonly HarvestUnit $unit,
        public readonly float $amount,
    ) {
        if ($amount <= 0) {
            throw new InvalidArgumentException('Harvest quantity must be positive.');
        }
    }

    public static function count(int $quantity): self
    {
        return new self(HarvestUnit::Count, (float) $quantity);
    }

    public static function weightKg(float $weightKg): self
    {
        return new self(HarvestUnit::WeightKg, $weightKg);
    }

    /**
     * @param  array{quantity?: int|null, weight_kg?: float|null}  $attributes
     */
    public static function fromArray(array $attributes): self
    {
        $quantity = $attributes['quantity'] ?? null;
        $weightKg = $attributes['weight_kg'] ?? null;

        if ($quantity !== null && $weightKg !== null) {
            throw new InvalidArgumentException('A harvest is recorded in either count or weight, not both.');
        }

        if ($quantity !== null) {
            return self::count((int) $quantity);
        }

        if ($weightKg !== null) {
            return self::weightKg((float) $weightKg);
        }

        throw new InvalidArgumentException('A harvest quantity requires either a count or a weight.');
    }

    public function toArray(): array
    {
        return match ($this->unit) {
            HarvestUnit::Count => ['quantity' => (int) $this->amount, 'weight_kg' => null],
            HarvestUnit::WeightKg => ['quantity' => null, 'weight_kg' => $this->amount],
        };
    }
}
