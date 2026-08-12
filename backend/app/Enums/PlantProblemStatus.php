<?php

namespace App\Enums;

enum PlantProblemStatus: string
{
    case Pending = 'pending';
    case Diagnosed = 'diagnosed';
    case Failed = 'failed';
    case Confirmed = 'confirmed';
}
