<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\CreatesParkingLot;
use Tests\TestCase;

class UnparkVehicleTest extends TestCase
{
    use CreatesParkingLot;
    use RefreshDatabase;

    public function test_van_unpark_frees_all_spots(): void
    {
        $lot = $this->createParkingLot();

        $this->postJson("/api/parking-lots/{$lot->id}/park", [
            'licence_plate' => 'VAN-1',
            'type' => 'van',
        ])->assertCreated();

        $availabilityWhileParked = $this->getJson("/api/parking-lots/{$lot->id}/availability")
            ->json('data.available_by_spot_type.car');

        $this->postJson("/api/parking-lots/{$lot->id}/unpark", [
            'licence_plate' => 'VAN-1',
        ])
            ->assertOk()
            ->assertJsonPath('freed_spots', ['C1', 'C2', 'C3']);

        $availabilityAfter = $this->getJson("/api/parking-lots/{$lot->id}/availability")
            ->json('data.available_by_spot_type.car');

        $this->assertSame($availabilityWhileParked + 3, $availabilityAfter);
    }
}
