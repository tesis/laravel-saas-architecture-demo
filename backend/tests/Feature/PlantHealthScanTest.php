<?php

namespace Tests\Feature;

use App\DTO\PlantDiagnosisResult;
use App\Enums\PlantProblemStatus;
use App\Exceptions\PlantHealthProviderException;
use App\Models\GardenPlanting;
use App\Models\User;
use App\Providers\PlantHealth\PlantHealthProviderInterface;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PlantHealthScanTest extends TestCase
{
    use RefreshDatabase;

    public function test_plant_health_provider_result_is_normalized_correctly(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();
        $planting = GardenPlanting::factory()->for($user)->create();

        // Queue is "sync" in testing, so the job — and therefore the fake
        // provider call — runs inline within this request.
        $response = $this->actingAs($user, 'sanctum')->postJson(
            "/api/plantings/{$planting->id}/plant-problems",
            ['image' => UploadedFile::fake()->image('leaf.jpg')],
        );

        $response->assertStatus(202);

        $plantProblem = $planting->plantProblems()->firstOrFail();
        $this->assertEquals(PlantProblemStatus::Diagnosed, $plantProblem->status);
        $this->assertEquals('fake', $plantProblem->provider_name);

        // Normalized shape: at most 3 suggestions, each with type/label/confidence,
        // ranked highest confidence first — regardless of the provider's own
        // internal representation.
        $suggestions = $plantProblem->provider_suggestions;
        $this->assertLessThanOrEqual(3, count($suggestions));
        $this->assertNotEmpty($suggestions);

        foreach ($suggestions as $suggestion) {
            $this->assertArrayHasKey('type', $suggestion);
            $this->assertArrayHasKey('label', $suggestion);
            $this->assertArrayHasKey('confidence', $suggestion);
        }

        $confidences = array_column($suggestions, 'confidence');
        $sorted = $confidences;
        rsort($sorted);
        $this->assertEquals($sorted, $confidences, 'Suggestions must be ranked highest-confidence first.');
    }

    public function test_provider_failure_is_handled_safely(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();
        $planting = GardenPlanting::factory()->for($user)->create();

        $this->app->bind(PlantHealthProviderInterface::class, fn () => new class implements PlantHealthProviderInterface
        {
            public function analyze(string $imagePath): PlantDiagnosisResult
            {
                throw new PlantHealthProviderException('Provider unavailable.');
            }
        });

        $response = $this->actingAs($user, 'sanctum')->postJson(
            "/api/plantings/{$planting->id}/plant-problems",
            ['image' => UploadedFile::fake()->image('leaf.jpg')],
        );

        // The upload itself still succeeds — the failure happens in the
        // async scan step and never bubbles up as a request-level error.
        $response->assertStatus(202);

        $plantProblem = $planting->plantProblems()->firstOrFail();
        $this->assertEquals(PlantProblemStatus::Failed, $plantProblem->status);
        $this->assertNull($plantProblem->provider_suggestions);
    }
}
