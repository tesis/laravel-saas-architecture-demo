<?php

namespace Tests\Feature;

use App\Models\GardenPlanting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HarvestValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_harvest_quantity_must_be_positive(): void
    {
        $user = User::factory()->create();
        $planting = GardenPlanting::factory()->for($user)->create();

        $response = $this->actingAs($user, 'sanctum')->postJson("/api/plantings/{$planting->id}/harvests", [
            'quantity' => 0,
            'harvested_at' => now()->format('Y-m-d'),
        ]);

        $response->assertStatus(422)->assertJsonValidationErrors('quantity');
    }

    public function test_harvest_requires_either_quantity_or_weight_not_neither(): void
    {
        $user = User::factory()->create();
        $planting = GardenPlanting::factory()->for($user)->create();

        $response = $this->actingAs($user, 'sanctum')->postJson("/api/plantings/{$planting->id}/harvests", [
            'harvested_at' => now()->format('Y-m-d'),
        ]);

        $response->assertStatus(422);
    }

    public function test_harvest_by_weight_is_recorded_correctly(): void
    {
        $user = User::factory()->create();
        $planting = GardenPlanting::factory()->for($user)->create();

        $response = $this->actingAs($user, 'sanctum')->postJson("/api/plantings/{$planting->id}/harvests", [
            'weight_kg' => 1.5,
            'harvested_at' => now()->format('Y-m-d'),
        ]);

        $response->assertCreated();
        $this->assertDatabaseHas('harvests', [
            'garden_planting_id' => $planting->id,
            'quantity' => null,
            'weight_kg' => 1.5,
        ]);
    }
}
