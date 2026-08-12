<?php

namespace App\Actions;

use App\Enums\PlantProblemStatus;
use App\Enums\PlantProblemType;
use App\Models\PlantProblem;
use Illuminate\Validation\ValidationException;

/**
 * Turns a provider suggestion (or a user correction) into the confirmed
 * diagnosis. `confirmed_type` is always set explicitly by this action from
 * a value the caller provides — never defaulted from the top provider
 * suggestion automatically, so a low-confidence guess can never become
 * "confirmed" without a human actually looking at it. See docs/decisions.md.
 */
class ConfirmPlantDiagnosisAction
{
    public function execute(PlantProblem $plantProblem, PlantProblemType $confirmedType): PlantProblem
    {
        if ($plantProblem->status !== PlantProblemStatus::Diagnosed) {
            throw ValidationException::withMessages([
                'plant_problem' => ['Only a successfully diagnosed scan can be confirmed.'],
            ]);
        }

        $plantProblem->update([
            'status' => PlantProblemStatus::Confirmed,
            'confirmed_type' => $confirmedType,
            'confirmed_at' => now(),
        ]);

        return $plantProblem;
    }
}
