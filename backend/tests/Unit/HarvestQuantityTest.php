<?php

namespace Tests\Unit;

use App\Enums\HarvestUnit;
use App\ValueObjects\HarvestQuantity;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class HarvestQuantityTest extends TestCase
{
    public function test_count_must_be_positive(): void
    {
        $this->expectException(InvalidArgumentException::class);
        HarvestQuantity::count(0);
    }

    public function test_weight_must_be_positive(): void
    {
        $this->expectException(InvalidArgumentException::class);
        HarvestQuantity::weightKg(-0.5);
    }

    public function test_cannot_specify_both_quantity_and_weight(): void
    {
        $this->expectException(InvalidArgumentException::class);
        HarvestQuantity::fromArray(['quantity' => 3, 'weight_kg' => 1.2]);
    }

    public function test_requires_either_quantity_or_weight(): void
    {
        $this->expectException(InvalidArgumentException::class);
        HarvestQuantity::fromArray([]);
    }

    public function test_from_array_builds_a_count_quantity(): void
    {
        $quantity = HarvestQuantity::fromArray(['quantity' => 5]);

        $this->assertEquals(HarvestUnit::Count, $quantity->unit);
        $this->assertEquals(5.0, $quantity->amount);
        $this->assertEquals(['quantity' => 5, 'weight_kg' => null], $quantity->toArray());
    }
}
