<?php

namespace App\Exceptions;

use Exception;

class PlantingAlreadyEndedException extends Exception
{
    public static function forPlanting(int $plantingId): self
    {
        return new self("Planting {$plantingId} has already ended and cannot be harvested or ended again.");
    }
}
