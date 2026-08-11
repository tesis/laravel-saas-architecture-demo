<?php

namespace App\Models;

use App\Enums\HarvestUnit;
use Database\Factories\HarvestFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Harvest rows are immutable history once created — never edited, only
 * ever added. See docs/decisions.md ("Why domain history records are
 * immutable where appropriate").
 */
class Harvest extends Model
{
    /** @use HasFactory<HarvestFactory> */
    use HasFactory;

    protected $fillable = [
        'garden_planting_id',
        'harvested_at',
        'quantity',
        'weight_kg',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'harvested_at' => 'date',
            'quantity' => 'integer',
            'weight_kg' => 'decimal:2',
        ];
    }

    public function planting(): BelongsTo
    {
        return $this->belongsTo(GardenPlanting::class, 'garden_planting_id');
    }

    public function unit(): HarvestUnit
    {
        return $this->quantity !== null ? HarvestUnit::Count : HarvestUnit::WeightKg;
    }
}
