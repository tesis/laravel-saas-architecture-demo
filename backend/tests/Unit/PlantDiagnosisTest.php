<?php

namespace Tests\Unit;

use App\Enums\PlantProblemType;
use App\ValueObjects\PlantDiagnosis;
use PHPUnit\Framework\TestCase;

class PlantDiagnosisTest extends TestCase
{
    public function test_confidence_at_or_above_threshold_is_confident(): void
    {
        $diagnosis = new PlantDiagnosis(PlantProblemType::Pest, 'Aphids', PlantDiagnosis::CONFIDENT_THRESHOLD);

        $this->assertTrue($diagnosis->isConfident());
    }

    public function test_confidence_below_threshold_is_not_confident(): void
    {
        $diagnosis = new PlantDiagnosis(PlantProblemType::Pest, 'Aphids', PlantDiagnosis::CONFIDENT_THRESHOLD - 0.01);

        $this->assertFalse($diagnosis->isConfident());
    }
}
