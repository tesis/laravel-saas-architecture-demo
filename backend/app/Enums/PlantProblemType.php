<?php

namespace App\Enums;

/**
 * A small illustrative taxonomy of plant-problem categories. Not a
 * production diagnosis taxonomy — see docs/decisions.md.
 */
enum PlantProblemType: string
{
    case Pest = 'pest';
    case Disease = 'disease';
    case NutrientDeficiency = 'nutrient_deficiency';
    case EnvironmentalStress = 'environmental_stress';
    case Unknown = 'unknown';
}
