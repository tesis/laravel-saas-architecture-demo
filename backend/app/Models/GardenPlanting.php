<?php

namespace App\Models;

use App\Enums\PlantingOutcome;
use App\Enums\PlantingStatus;
use Database\Factories\GardenPlantingFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GardenPlanting extends Model
{
    /** @use HasFactory<GardenPlantingFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'plant_id',
        'location_note',
        'quantity',
        'planted_at',
        'ended_at',
        'status',
        'outcome',
    ];

    protected function casts(): array
    {
        return [
            'planted_at' => 'date',
            'ended_at' => 'date',
            'status' => PlantingStatus::class,
            'outcome' => PlantingOutcome::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function plant(): BelongsTo
    {
        return $this->belongsTo(Plant::class);
    }

    public function harvests(): HasMany
    {
        return $this->hasMany(Harvest::class);
    }

    public function plantProblems(): HasMany
    {
        return $this->hasMany(PlantProblem::class);
    }

    public function isActive(): bool
    {
        return $this->status === PlantingStatus::Active;
    }
}
