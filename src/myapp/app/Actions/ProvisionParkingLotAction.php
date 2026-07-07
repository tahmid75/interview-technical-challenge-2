<?php

namespace App\Actions;

use App\Models\ParkingLot;
use Database\Seeders\DefaultLotLayoutSeeder;
use Illuminate\Support\Facades\DB;

class ProvisionParkingLotAction
{
    public function __construct(
        private readonly DefaultLotLayoutSeeder $layoutSeeder,
    ) {
    }

    public function execute(string $name): ParkingLot
    {
        return DB::transaction(function () use ($name) {
            $parkingLot = ParkingLot::create([
                'name' => $name,
                'slug' => ParkingLot::generateSlug($name),
            ]);

            $this->layoutSeeder->seedForLot($parkingLot);

            return $parkingLot->load(['sections.parkingSpots']);
        });
    }
}
