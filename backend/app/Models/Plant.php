<?php

namespace App\Models;

use App\Enums\HarvestType;
use Database\Factories\PlantFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A tiny demo catalog entry — deliberately not a real production plant
 * library (taxonomy, spacing, companions, imagery). Just enough fields to
 * drive the planting/harvest/diagnosis slice. See docs/decisions.md.
 */
class Plant extends Model
{
    /** @use HasFactory<PlantFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'default_harvest_type',
    ];

    protected function casts(): array
    {
        return [
            'default_harvest_type' => HarvestType::class,
        ];
    }

    public function plantings(): HasMany
    {
        return $this->hasMany(GardenPlanting::class);
    }
}
