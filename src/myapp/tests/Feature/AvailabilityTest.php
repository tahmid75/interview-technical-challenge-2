<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\CreatesParkingLot;
use Tests\TestCase;

class AvailabilityTest extends TestCase
{
    use CreatesParkingLot;
    use RefreshDatabase;

    public function test_availability_returns_expected_breakdown(): void
    {
        $lot = $this->createParkingLot();

        $this->getJson("/api/parking-lots/{$lot->id}/availability")
            ->assertOk()
            ->assertJsonPath('data.capacity.motorcycle', 2)
            ->assertJsonPath('data.capacity.car', 15)
            ->assertJsonPath('data.capacity.total', 17)
            ->assertJsonPath('data.available_by_vehicle_type.motorcycle', 17)
            ->assertJsonPath('data.available_by_vehicle_type.car', 15)
            ->assertJsonPath('data.available_by_vehicle_type.van', 8);
    }
}
