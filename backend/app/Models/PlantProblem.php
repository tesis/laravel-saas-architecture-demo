<?php

namespace App\Models;

use App\Enums\PlantProblemStatus;
use App\Enums\PlantProblemType;
use App\ValueObjects\PlantDiagnosis;
use Database\Factories\PlantProblemFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * `provider_suggestions`/`provider_name` hold what the provider said,
 * untouched. `confirmed_type` is set only once a human accepts or corrects
 * a suggestion — the two are never merged into one column, so "what the AI
 * guessed" and "what's actually true" stay independently inspectable. See
 * docs/decisions.md.
 */
class PlantProblem extends Model
{
    /** @use HasFactory<PlantProblemFactory> */
    use HasFactory;

    protected $fillable = [
        'garden_planting_id',
        'image_path',
        'status',
        'provider_name',
        'provider_suggestions',
        'confirmed_type',
        'confirmed_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => PlantProblemStatus::class,
            'provider_suggestions' => 'array',
            'confirmed_type' => PlantProblemType::class,
            'confirmed_at' => 'datetime',
        ];
    }

    public function planting(): BelongsTo
    {
        return $this->belongsTo(GardenPlanting::class, 'garden_planting_id');
    }

    /**
     * True when the top provider suggestion falls below the confidence
     * threshold PlantDiagnosis enforces — the frontend uses this to force
     * an explicit type choice instead of a one-tap "accept" affordance.
     * Confirming still always requires an explicit confirmed_type either
     * way; see ConfirmPlantDiagnosisAction.
     */
    public function requiresManualReview(): bool
    {
        $topConfidence = $this->provider_suggestions[0]['confidence'] ?? null;

        return $topConfidence === null || $topConfidence < PlantDiagnosis::CONFIDENT_THRESHOLD;
    }
}
