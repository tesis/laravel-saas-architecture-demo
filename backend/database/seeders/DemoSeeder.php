<?php

namespace Database\Seeders;

use App\Enums\HarvestType;
use App\Models\GardenPlanting;
use App\Models\Plant;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Fake demo data only — a single demo user with a handful of plantings in
 * different lifecycle states, enough to click through the frontend slice.
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::factory()->create([
            'name' => 'Demo Gardener',
            'email' => 'demo@example.com',
            'password' => bcrypt('password'),
        ]);

        $tomato = Plant::factory()->create(['name' => 'Tomato', 'slug' => 'tomato', 'default_harvest_type' => HarvestType::Continuous]);
        $carrot = Plant::factory()->create(['name' => 'Carrot', 'slug' => 'carrot', 'default_harvest_type' => HarvestType::Single]);
        $basil = Plant::factory()->create(['name' => 'Basil', 'slug' => 'basil', 'default_harvest_type' => HarvestType::Continuous]);

        GardenPlanting::factory()->create([
            'user_id' => $user->id,
            'plant_id' => $tomato->id,
            'location_note' => 'Raised bed, north side',
            'quantity' => 4,
        ]);

        GardenPlanting::factory()->create([
            'user_id' => $user->id,
            'plant_id' => $carrot->id,
            'location_note' => 'Container row',
            'quantity' => 20,
        ]);

        GardenPlanting::factory()->ended()->create([
            'user_id' => $user->id,
            'plant_id' => $basil->id,
            'location_note' => 'Windowsill pot',
            'quantity' => 2,
        ]);
    }
}
