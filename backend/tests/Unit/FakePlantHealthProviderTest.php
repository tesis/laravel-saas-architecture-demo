<?php

namespace Tests\Unit;

use App\Providers\PlantHealth\FakePlantHealthProvider;
use PHPUnit\Framework\TestCase;

class FakePlantHealthProviderTest extends TestCase
{
    public function test_analysis_is_deterministic_for_the_same_image_path(): void
    {
        $provider = new FakePlantHealthProvider();

        $first = $provider->analyze('plant-problems/leaf-a.jpg');
        $second = $provider->analyze('plant-problems/leaf-a.jpg');

        $this->assertEquals($first->toArray(), $second->toArray());
    }

    public function test_different_images_can_produce_different_results(): void
    {
        $provider = new FakePlantHealthProvider();

        $a = $provider->analyze('plant-problems/leaf-a.jpg');
        $b = $provider->analyze('plant-problems/leaf-b.jpg');

        $this->assertNotEquals($a->toArray(), $b->toArray());
    }

    public function test_returns_at_most_three_suggestions_ranked_by_confidence(): void
    {
        $provider = new FakePlantHealthProvider();
        $result = $provider->analyze('plant-problems/leaf-a.jpg');

        $this->assertLessThanOrEqual(3, count($result->suggestions));

        $confidences = array_map(fn ($s) => $s->confidence, $result->suggestions);
        $sorted = $confidences;
        rsort($sorted);
        $this->assertEquals($sorted, $confidences);
    }
}
