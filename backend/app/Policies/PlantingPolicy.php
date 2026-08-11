<?php

namespace App\Policies;

use App\Models\GardenPlanting;
use App\Models\User;

class PlantingPolicy
{
    public function view(User $user, GardenPlanting $planting): bool
    {
        return $planting->user_id === $user->id;
    }

    public function update(User $user, GardenPlanting $planting): bool
    {
        return $planting->user_id === $user->id;
    }
}
