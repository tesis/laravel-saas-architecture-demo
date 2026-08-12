<?php

namespace Tests\Feature;

use App\Models\GardenPlanting;
use App\Models\PlantProblem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlantDiagnosisConfirmationTest extends TestCase
{
    use RefreshDatabase;

    public function test_low_confidence_diagnosis_is_not_silently_confirmed(): void
    {
        $user = User::factory()->create();
        $planting = GardenPlanting::factory()->for($user)->create();
        $plantProblem = PlantProblem::factory()->for($planting, 'planting')->lowConfidence()->create();

        $this->assertTrue($plantProblem->requiresManualReview());

        // No confirmed_type provided — there is no "just accept it" shortcut,
        // confirming always requires an explicit human choice of type.
        $response = $this->actingAs($user, 'sanctum')
            ->postJson("/api/plant-problems/{$plantProblem->id}/confirm", []);

        $response->assertStatus(422)->assertJsonValidationErrors('confirmed_type');
        $this->assertNull($plantProblem->fresh()->confirmed_type);
    }

    public function test_user_correction_overrides_the_provider_suggestion(): void
    {
        $user = User::factory()->create();
        $planting = GardenPlanting::factory()->for($user)->create();
        $plantProblem = PlantProblem::factory()->for($planting, 'planting')->diagnosed()->create();

        // Provider's top suggestion was "pest" (see PlantProblemFactory::diagnosed()).
        $this->assertEquals('pest', $plantProblem->provider_suggestions[0]['type']);

        $response = $this->actingAs($user, 'sanctum')
            ->postJson("/api/plant-problems/{$plantProblem->id}/confirm", ['confirmed_type' => 'disease']);

        $response->assertOk();

        $plantProblem->refresh();
        $this->assertEquals(\App\Enums\PlantProblemType::Disease, $plantProblem->confirmed_type);
        // The raw provider suggestions stay untouched by the correction —
        // what the provider guessed and what the user confirmed never merge.
        $this->assertEquals('pest', $plantProblem->provider_suggestions[0]['type']);
    }
}
