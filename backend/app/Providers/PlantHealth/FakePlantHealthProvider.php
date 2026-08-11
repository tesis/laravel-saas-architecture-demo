<?php

namespace App\Providers\PlantHealth;

use App\DTO\PlantDiagnosisResult;
use App\Enums\PlantProblemType;
use App\ValueObjects\PlantDiagnosis;

/**
 * Deterministic stand-in for a real computer-vision provider, used by
 * default in this demo so it's runnable without any external API key.
 * "Deterministic" matters here: the same image path always yields the same
 * suggestions, which is what makes the confirm/correct feature tests
 * reliable without mocking.
 */
class FakePlantHealthProvider implements PlantHealthProviderInterface
{
    /**
     * @var list<array{type: PlantProblemType, label: string}>
     */
    private const CATALOG = [
        ['type' => PlantProblemType::Pest, 'label' => 'Aphid infestation'],
        ['type' => PlantProblemType::Disease, 'label' => 'Powdery mildew'],
        ['type' => PlantProblemType::NutrientDeficiency, 'label' => 'Nitrogen deficiency'],
        ['type' => PlantProblemType::EnvironmentalStress, 'label' => 'Sunscald'],
        ['type' => PlantProblemType::Pest, 'label' => 'Spider mites'],
        ['type' => PlantProblemType::Disease, 'label' => 'Blossom end rot'],
    ];

    public function analyze(string $imagePath): PlantDiagnosisResult
    {
        $seed = crc32($imagePath);

        $ranked = collect(self::CATALOG)
            ->values()
            ->map(function (array $entry, int $index) use ($seed) {
                // Deterministic per-image, per-catalog-entry pseudo-confidence.
                $confidence = (($seed + $index * 97) % 1000) / 1000;

                return new PlantDiagnosis($entry['type'], $entry['label'], $confidence);
            })
            ->sortByDesc(fn (PlantDiagnosis $d) => $d->confidence)
            ->take(3)
            ->values()
            ->all();

        return new PlantDiagnosisResult(
            providerName: 'fake',
            suggestions: $ranked,
            rawResponse: ['seed' => $seed, 'catalog_size' => count(self::CATALOG)],
        );
    }
}
