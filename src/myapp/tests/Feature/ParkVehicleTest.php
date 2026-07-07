<?php

namespace Tests\Feature;

use App\Enums\SpotType;
use App\Models\ParkingSpot;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\CreatesParkingLot;
use Tests\TestCase;

class ParkVehicleTest extends TestCase
{
    use CreatesParkingLot;
    use RefreshDatabase;

    public function test_motorcycle_falls_back_to_car_spot(): void
    {
        $lot = $this->createParkingLot();

        $this->postJson("/api/parking-lots/{$lot->id}/park", [
            'licence_plate' => 'MOTO-1',
            'type' => 'motorcycle',
        ])->assertCreated();

        $this->postJson("/api/parking-lots/{$lot->id}/park", [
            'licence_plate' => 'MOTO-2',
            'type' => 'motorcycle',
        ])->assertCreated();

        $availabilityBefore = $this->getJson("/api/parking-lots/{$lot->id}/availability")
            ->assertOk()
            ->json('data.available_by_spot_type.car');

        $response = $this->postJson("/api/parking-lots/{$lot->id}/park", [
            'licence_plate' => 'MOTO-3',
            'type' => 'motorcycle',
        ]);

        $response->assertCreated();
        $this->assertStringStartsWith('C', $response->json('data.spots.0'));

        $availabilityAfter = $this->getJson("/api/parking-lots/{$lot->id}/availability")
            ->json('data.available_by_spot_type.car');

        $this->assertSame($availabilityBefore - 1, $availabilityAfter);
    }

    public function test_car_rejected_when_only_motorcycle_spots_free(): void
    {
        $lot = $this->createParkingLot();

        ParkingSpot::query()
            ->where('parking_lot_id', $lot->id)
            ->where('type', SpotType::Car)
            ->pluck('label')
            ->each(function (string $label, int $index) use ($lot) {
                $this->postJson("/api/parking-lots/{$lot->id}/park", [
                    'licence_plate' => 'CAR-'.$index,
                    'type' => 'car',
                ])->assertCreated();
            });

        $this->postJson("/api/parking-lots/{$lot->id}/park", [
            'licence_plate' => 'BLOCKED-CAR',
            'type' => 'car',
        ])
            ->assertStatus(409)
            ->assertJsonPath('error_code', 'NO_AVAILABLE_SPOT');
    }

    public function test_van_claims_three_consecutive_spots(): void
    {
        $lot = $this->createParkingLot();

        $availabilityBefore = $this->getJson("/api/parking-lots/{$lot->id}/availability")
            ->json('data.available_by_spot_type.car');

        $response = $this->postJson("/api/parking-lots/{$lot->id}/park", [
            'licence_plate' => 'VAN-1',
            'type' => 'van',
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.section', 'CarRowA')
            ->assertJsonCount(3, 'data.spots');

        $spots = $response->json('data.spots');
        $this->assertSame(['C1', 'C2', 'C3'], $spots);

        $availabilityAfter = $this->getJson("/api/parking-lots/{$lot->id}/availability")
            ->json('data.available_by_spot_type.car');

        $this->assertSame($availabilityBefore - 3, $availabilityAfter);
    }

    public function test_van_rejected_when_spots_fragmented(): void
    {
        $lot = $this->createParkingLot();

        ParkingSpot::query()
            ->where('parking_lot_id', $lot->id)
            ->where('type', SpotType::Car)
            ->whereHas('section', fn ($query) => $query->where('name', 'CarRowA'))
            ->pluck('label')
            ->each(function (string $label, int $index) use ($lot) {
                $this->postJson("/api/parking-lots/{$lot->id}/park", [
                    'licence_plate' => 'ROW-A-'.$index,
                    'type' => 'car',
                ])->assertCreated();
            });

        $this->postJson("/api/parking-lots/{$lot->id}/park", [
            'licence_plate' => 'VAN-FAIL',
            'type' => 'van',
        ])
            ->assertStatus(409)
            ->assertJsonPath('error_code', 'NO_AVAILABLE_SPOT');
    }
}
