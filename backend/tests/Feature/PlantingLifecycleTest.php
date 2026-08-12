<?php

namespace Tests\Feature;

use App\Enums\HarvestType;
use App\Enums\PlantingStatus;
use App\Models\GardenPlanting;
use App\Models\Plant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlantingLifecycleTest extends TestCase
{
    use RefreshDatabase;

    public function test_cannot_harvest_an_ended_planting(): void
    {
        $user = User::factory()->create();
        $planting = GardenPlanting::factory()->ended()->for($user)->create();

        $response = $this->actingAs($user, 'sanctum')
            ->postJson("/api/plantings/{$planting->id}/harvests", [
                'quantity' => 5,
                'harvested_at' => now()->format('Y-m-d'),
            ]);

        $response->assertStatus(422);
        $this->assertDatabaseCount('harvests', 0);
    }

    public function test_ending_a_planting_preserves_harvest_history(): void
    {
        $user = User::factory()->create();
        $plant = Plant::factory()->create(['default_harvest_type' => HarvestType::Continuous]);
        $planting = GardenPlanting::factory()->for($user)->create(['plant_id' => $plant->id]);

        $this->actingAs($user, 'sanctum')->postJson("/api/plantings/{$planting->id}/harvests", [
            'quantity' => 3,
            'harvested_at' => now()->subDay()->format('Y-m-d'),
        ])->assertCreated();

        // Continuous crop: still active after one harvest.
        $this->assertEquals(PlantingStatus::Active, $planting->fresh()->status);

        $response = $this->actingAs($user, 'sanctum')->postJson("/api/plantings/{$planting->id}/end", [
            'outcome' => 'removed',
            'ended_at' => now()->format('Y-m-d'),
        ]);

        $response->assertOk();
        $this->assertEquals(PlantingStatus::Ended, $planting->fresh()->status);
        // The harvest recorded before ending is untouched by the ending action.
        $this->assertDatabaseCount('harvests', 1);
        $this->assertDatabaseHas('harvests', ['garden_planting_id' => $planting->id, 'quantity' => 3]);
    }

    public function test_single_harvest_crop_ends_automatically_on_its_one_harvest(): void
    {
        $user = User::factory()->create();
        $plant = Plant::factory()->create(['default_harvest_type' => HarvestType::Single]);
        $planting = GardenPlanting::factory()->for($user)->create(['plant_id' => $plant->id]);

        $this->actingAs($user, 'sanctum')->postJson("/api/plantings/{$planting->id}/harvests", [
            'quantity' => 8,
            'harvested_at' => now()->format('Y-m-d'),
        ])->assertCreated();

        $planting->refresh();
        $this->assertEquals(PlantingStatus::Ended, $planting->status);
        $this->assertEquals(\App\Enums\PlantingOutcome::Harvested, $planting->outcome);
    }

    public function test_unauthorized_user_cannot_mutate_another_users_planting(): void
    {
        $owner = User::factory()->create();
        $stranger = User::factory()->create();
        $planting = GardenPlanting::factory()->for($owner)->create();

        $response = $this->actingAs($stranger, 'sanctum')->postJson("/api/plantings/{$planting->id}/harvests", [
            'quantity' => 1,
            'harvested_at' => now()->format('Y-m-d'),
        ]);

        $response->assertStatus(403);
        $this->assertDatabaseCount('harvests', 0);
    }

    public function test_unauthorized_user_cannot_view_another_users_planting(): void
    {
        $owner = User::factory()->create();
        $stranger = User::factory()->create();
        $planting = GardenPlanting::factory()->for($owner)->create();

        $this->actingAs($stranger, 'sanctum')
            ->getJson("/api/plantings/{$planting->id}")
            ->assertStatus(403);
    }

    public function test_listing_plantings_only_returns_the_authenticated_users_own(): void
    {
        $user = User::factory()->create();
        $stranger = User::factory()->create();
        GardenPlanting::factory()->for($user)->create();
        GardenPlanting::factory()->for($stranger)->create();

        $response = $this->actingAs($user, 'sanctum')->getJson('/api/plantings');

        $response->assertOk();
        $this->assertCount(1, $response->json('data'));
    }
}
