<?php

namespace App\DTO;

use App\ValueObjects\PlantDiagnosis;

/**
 * The normalized output of a PlantHealthProviderInterface call: a ranked
 * list of suggestions plus the untouched provider payload. Keeping both lets
 * PlantHealthService store what the provider actually said (raw) separately
 * from what the UI shows (suggestions) — see docs/decisions.md on why raw
 * provider output and user-confirmed results are never conflated.
 *
 * @param  PlantDiagnosis[]  $suggestions  Ranked highest-confidence first, top 3 kept.
 */
final class PlantDiagnosisResult
{
    public function __construct(
        public readonly string $providerName,
        public readonly array $suggestions,
        public readonly array $rawResponse,
    ) {}

    public function topSuggestion(): ?PlantDiagnosis
    {
        return $this->suggestions[0] ?? null;
    }

    public function toArray(): array
    {
        return [
            'provider' => $this->providerName,
            'suggestions' => array_map(fn (PlantDiagnosis $d) => $d->toArray(), $this->suggestions),
        ];
    }
}
