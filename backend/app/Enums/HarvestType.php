<?php

namespace App\Enums;

/**
 * Whether a plant is harvested once and done, or keeps producing across
 * multiple harvest events (e.g. cut-and-come-again crops).
 */
enum HarvestType: string
{
    case Single = 'single';
    case Continuous = 'continuous';
}
