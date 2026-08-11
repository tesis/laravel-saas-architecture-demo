<?php

namespace App\Providers\PlantHealth;

use App\DTO\PlantDiagnosisResult;
use App\Enums\PlantProblemType;
use App\Exceptions\PlantHealthProviderException;
use App\ValueObjects\PlantDiagnosis;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Throwable;

/**
 * EXAMPLE ADAPTER — illustrates how a real computer-vision API would be
 * plugged in behind PlantHealthProviderInterface. It is NOT wired up by
 * default (see AppServiceProvider) and ships with no real endpoint or key:
 * `services.plant_health.url`/`.key` are placeholders in config/services.php,
 * read from env vars that are unset in this repo.
 *
 * The only job of this class is normalization: whatever shape the real API
 * returns, it becomes the same PlantDiagnosisResult/PlantDiagnosis shape the
 * FakePlantHealthProvider produces, so nothing downstream needs to know or
 * care which provider is configured.
 */
class ExampleExternalPlantHealthProvider implements PlantHealthProviderInterface
{
    public function __construct(
        private readonly string $apiUrl,
        private readonly string $apiKey,
    ) {}

    public function analyze(string $imagePath): PlantDiagnosisResult
    {
        try {
            $response = Http::withToken($this->apiKey)
                ->attach('image', Storage::get($imagePath), basename($imagePath))
                ->timeout(15)
                ->post("{$this->apiUrl}/v1/identify")
                ->throw();
        } catch (Throwable $e) {
            throw new PlantHealthProviderException(
                "Example provider request failed: {$e->getMessage()}",
                previous: $e,
            );
        }

        $payload = $response->json();

        $suggestions = collect($payload['results'] ?? [])
            ->take(3)
            ->map(fn (array $result) => new PlantDiagnosis(
                type: $this->mapProviderCategory($result['category'] ?? null),
                label: $result['name'] ?? 'Unknown',
                confidence: (float) ($result['probability'] ?? 0),
            ))
            ->all();

        return new PlantDiagnosisResult(
            providerName: 'example-external',
            suggestions: $suggestions,
            rawResponse: $payload,
        );
    }

    /**
     * Maps whatever category vocabulary the external API uses onto this
     * app's own PlantProblemType enum — the normalization boundary that
     * keeps a third party's taxonomy out of the rest of the codebase.
     */
    private function mapProviderCategory(?string $category): PlantProblemType
    {
        return match ($category) {
            'insect', 'pest' => PlantProblemType::Pest,
            'fungal', 'bacterial', 'viral' => PlantProblemType::Disease,
            'deficiency' => PlantProblemType::NutrientDeficiency,
            'abiotic' => PlantProblemType::EnvironmentalStress,
            default => PlantProblemType::Unknown,
        };
    }
}
