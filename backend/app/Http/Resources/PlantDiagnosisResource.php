<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\PlantProblem */
class PlantDiagnosisResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status,
            'provider' => $this->provider_name,
            // Top-3 ranked suggestions from the provider — never mutated
            // after the scan completes, even once confirmed_type is set.
            'suggestions' => $this->provider_suggestions ?? [],
            'requires_manual_review' => $this->status === \App\Enums\PlantProblemStatus::Diagnosed && $this->requiresManualReview(),
            'confirmed_type' => $this->confirmed_type,
            'confirmed_at' => $this->confirmed_at?->toIso8601String(),
        ];
    }
}
