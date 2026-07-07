<?php

namespace Database\Seeders;

use App\Enums\SpotType;
use App\Models\ParkingLot;
use App\Models\ParkingSpot;
use App\Models\Section;
use Illuminate\Database\Seeder;

class DefaultLotLayoutSeeder extends Seeder
{
    public function seedForLot(ParkingLot $parkingLot): void
    {
        $motorcycleBay = Section::create([
            'parking_lot_id' => $parkingLot->id,
            'name' => 'MotorcycleBay',
        ]);

        foreach (['M1', 'M2'] as $index => $label) {
            ParkingSpot::create([
                'parking_lot_id' => $parkingLot->id,
                'section_id' => $motorcycleBay->id,
                'type' => SpotType::Motorcycle,
                'position' => $index + 1,
                'label' => $label,
            ]);
        }

        $carRowA = Section::create([
            'parking_lot_id' => $parkingLot->id,
            'name' => 'CarRowA',
        ]);

        for ($position = 1; $position <= 10; $position++) {
            ParkingSpot::create([
                'parking_lot_id' => $parkingLot->id,
                'section_id' => $carRowA->id,
                'type' => SpotType::Car,
                'position' => $position,
                'label' => 'C'.$position,
            ]);
        }

        $carRowB = Section::create([
            'parking_lot_id' => $parkingLot->id,
            'name' => 'CarRowB',
        ]);

        $fragmentedPositions = [1, 3, 5, 7, 9];
        foreach ($fragmentedPositions as $position) {
            ParkingSpot::create([
                'parking_lot_id' => $parkingLot->id,
                'section_id' => $carRowB->id,
                'type' => SpotType::Car,
                'position' => $position,
                'label' => 'C'.(10 + $position),
            ]);
        }
    }
}
