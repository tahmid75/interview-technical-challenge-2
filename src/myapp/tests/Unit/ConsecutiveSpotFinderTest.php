<?php

namespace Tests\Unit;

use App\Enums\SpotType;
use App\Models\ParkingSpot;
use App\Services\ConsecutiveSpotFinder;
use PHPUnit\Framework\TestCase;

class ConsecutiveSpotFinderTest extends TestCase
{
    private ConsecutiveSpotFinder $finder;

    protected function setUp(): void
    {
        parent::setUp();
        $this->finder = new ConsecutiveSpotFinder;
    }

    public function test_finds_three_consecutive_spots(): void
    {
        $spots = collect([
            $this->makeSpot(1, 1),
            $this->makeSpot(2, 2),
            $this->makeSpot(3, 3),
            $this->makeSpot(4, 5),
        ]);

        $window = $this->finder->findConsecutive($spots, 3);

        $this->assertNotNull($window);
        $this->assertSame([1, 2, 3], $window->pluck('position')->all());
    }

    public function test_returns_null_when_spots_are_fragmented(): void
    {
        $spots = collect([
            $this->makeSpot(1, 1),
            $this->makeSpot(2, 3),
            $this->makeSpot(3, 5),
            $this->makeSpot(4, 7),
            $this->makeSpot(5, 9),
        ]);

        $this->assertNull($this->finder->findConsecutive($spots, 3));
        $this->assertSame(0, $this->finder->countConsecutiveWindows($spots, 3));
    }

    public function test_counts_multiple_consecutive_windows(): void
    {
        $spots = collect([
            $this->makeSpot(1, 1),
            $this->makeSpot(2, 2),
            $this->makeSpot(3, 3),
            $this->makeSpot(4, 4),
            $this->makeSpot(5, 5),
        ]);

        $this->assertSame(3, $this->finder->countConsecutiveWindows($spots, 3));
    }

    private function makeSpot(int $id, int $position): ParkingSpot
    {
        $spot = new ParkingSpot([
            'type' => SpotType::Car,
            'position' => $position,
            'label' => 'C'.$id,
        ]);
        $spot->id = $id;

        return $spot;
    }
}
