<?php

namespace Tests\Unit;

use App\Enums\HarvestType;
use App\Enums\PlantingStatus;
use App\Exceptions\PlantingAlreadyEndedException;
use App\Models\GardenPlanting;
use App\Models\Plant;
use App\Services\PlantLifecycleService;
use PHPUnit\Framework\TestCase;

class PlantLifecycleServiceTest extends TestCase
{
    private PlantLifecycleService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new PlantLifecycleService();
    }

    private function plantingWithHarvestType(?HarvestType $type, PlantingStatus $status = PlantingStatus::Active): GardenPlanting
    {
        $plant = new Plant(['default_harvest_type' => $type]);
        $planting = new GardenPlanting(['status' => $status]);
        $planting->setRelation('plant', $plant);

        return $planting;
    }

    public function test_single_harvest_type_ends_after_harvest(): void
    {
        $planting = $this->plantingWithHarvestType(HarvestType::Single);

        $this->assertTrue($this->service->shouldEndAfterHarvest($planting));
    }

    public function test_continuous_harvest_type_does_not_end_after_harvest(): void
    {
        $planting = $this->plantingWithHarvestType(HarvestType::Continuous);

        $this->assertFalse($this->service->shouldEndAfterHarvest($planting));
    }

    public function test_unset_harvest_type_defaults_to_ending_after_harvest(): void
    {
        $planting = $this->plantingWithHarvestType(null);

        $this->assertTrue($this->service->shouldEndAfterHarvest($planting));
    }

    public function test_cannot_record_harvest_on_an_ended_planting(): void
    {
        $planting = $this->plantingWithHarvestType(HarvestType::Continuous, PlantingStatus::Ended);
        $planting->id = 42;

        $this->expectException(PlantingAlreadyEndedException::class);
        $this->service->assertCanRecordHarvest($planting);
    }
}
