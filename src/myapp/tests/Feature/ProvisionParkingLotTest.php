<?php

namespace Tests\Feature;

use App\Enums\SpotType;
use App\Models\ParkingSpot;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\CreatesParkingLot;
use Tests\TestCase;

class ProvisionParkingLotTest extends TestCase
{
    use CreatesParkingLot;
    use RefreshDatabase;

    public function test_can_provision_parking_lot_with_default_layout(): void
    {
        $response = $this->postJson('/api/parking-lots', [
            'name' => 'Downtown Garage',
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.name', 'Downtown Garage')
            ->assertJsonPath('data.spot_counts.motorcycle', 2)
            ->assertJsonPath('data.spot_counts.car', 15)
            ->assertJsonPath('data.spot_counts.total', 17);

        $this->assertDatabaseHas('parking_lots', ['name' => 'Downtown Garage']);
        $this->assertSame(17, ParkingSpot::count());
    }

    public function test_can_list_and_show_parking_lots(): void
    {
        $lot = $this->createParkingLot('Airport Lot');

        $this->getJson('/api/parking-lots')
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Airport Lot');

        $this->getJson("/api/parking-lots/{$lot->id}")
            ->assertOk()
            ->assertJsonPath('data.spot_counts.total', 17);
    }
}
