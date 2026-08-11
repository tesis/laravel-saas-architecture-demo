<?php

namespace App\ValueObjects;

use App\Enums\PlantProblemType;

/**
 * A single provider suggestion, normalized to this shape regardless of which
 * PlantHealthProviderInterface implementation produced it. The confidence
 * threshold lives here (not scattered across controllers/services) because
 * "is this trustworthy enough to act on" is a property of the diagnosis
 * itself, not of whoever happens to be asking.
 */
final class PlantDiagnosis
{
    public const CONFIDENT_THRESHOLD = 0.55;

    public function __construct(
        public readonly PlantProblemType $type,
        public readonly string $label,
        public readonly float $confidence,
    ) {}

    public function isConfident(): bool
    {
        return $this->confidence >= self::CONFIDENT_THRESHOLD;
    }

    public function toArray(): array
    {
        return [
            'type' => $this->type->value,
            'label' => $this->label,
            'confidence' => round($this->confidence, 4),
        ];
    }
}
