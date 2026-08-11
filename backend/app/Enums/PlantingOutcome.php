<?php

namespace App\Enums;

/**
 * Why a planting ended. Deliberately a small fixed set rather than a
 * configurable/translatable lookup table — see docs/decisions.md.
 */
enum PlantingOutcome: string
{
    case Harvested = 'harvested';
    case Failed = 'failed';
    case Removed = 'removed';
}
