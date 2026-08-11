<?php

namespace App\Providers\PlantHealth;

use App\DTO\PlantDiagnosisResult;
use App\Exceptions\PlantHealthProviderException;

/**
 * Every plant-health provider — fake or real — normalizes its response into
 * a PlantDiagnosisResult before returning it. Callers (PlantHealthService,
 * ScanPlantProblemJob) never see a provider-specific response shape, so
 * swapping providers never touches application code. See docs/decisions.md.
 */
interface PlantHealthProviderInterface
{
    /**
     * @param  string  $imagePath  Path to the uploaded image on the configured disk.
     *
     * @throws PlantHealthProviderException When the provider cannot produce a result.
     */
    public function analyze(string $imagePath): PlantDiagnosisResult;
}
