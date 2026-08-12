<?php

namespace App\Services;

use App\DTO\PlantDiagnosisResult;
use App\Enums\PlantProblemStatus;
use App\Exceptions\PlantHealthProviderException;
use App\Models\PlantProblem;
use App\Providers\PlantHealth\PlantHealthProviderInterface;
use Illuminate\Support\Facades\Log;

/**
 * The single place that talks to PlantHealthProviderInterface and persists
 * whatever comes back. Provider failures never bubble up as a 500 — a
 * failed scan is a normal, visible state (PlantProblemStatus::Failed), not
 * an exception the caller has to remember to catch. See docs/decisions.md.
 */
class PlantHealthService
{
    public function __construct(
        private readonly PlantHealthProviderInterface $provider,
    ) {}

    public function scan(PlantProblem $plantProblem): PlantProblem
    {
        try {
            $result = $this->provider->analyze($plantProblem->image_path);
        } catch (PlantHealthProviderException $e) {
            Log::warning('Plant health provider failed to analyze image.', [
                'plant_problem_id' => $plantProblem->id,
                'error' => $e->getMessage(),
            ]);

            $plantProblem->update(['status' => PlantProblemStatus::Failed]);

            return $plantProblem;
        }

        $this->store($plantProblem, $result);

        return $plantProblem;
    }

    private function store(PlantProblem $plantProblem, PlantDiagnosisResult $result): void
    {
        $plantProblem->update([
            'status' => PlantProblemStatus::Diagnosed,
            'provider_name' => $result->providerName,
            'provider_suggestions' => $result->toArray()['suggestions'],
        ]);
    }
}
