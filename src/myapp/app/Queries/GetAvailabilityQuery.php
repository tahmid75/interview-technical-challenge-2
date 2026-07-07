<?php

namespace App\Queries;

use App\DTOs\AvailabilityResult;
use App\Enums\SpotType;
use App\Models\ParkingLot;
use App\Models\ParkingSpot;
use App\Services\ConsecutiveSpotFinder;

class GetAvailabilityQuery
{
    public function __construct(
        private readonly ConsecutiveSpotFinder $spotFinder,
    ) {
    }

    public function execute(ParkingLot $parkingLot): AvailabilityResult
    {
        $spots = ParkingSpot::query()
            ->where('parking_lot_id', $parkingLot->id)
            ->get();

        $occupiedSpotIds = ParkingSpot::query()
            ->where('parking_lot_id', $parkingLot->id)
            ->whereHas('parkingSessions', function ($query) {
                $query->whereNull('unparked_at');
            })
            ->pluck('id');

        $occupiedLookup = $occupiedSpotIds->flip();

        $availableSpots = $spots->filter(fn (ParkingSpot $spot) => ! $occupiedLookup->has($spot->id));
        $occupiedSpots = $spots->filter(fn (ParkingSpot $spot) => $occupiedLookup->has($spot->id));

        $motorcycleCapacity = $spots->where('type', SpotType::Motorcycle)->count();
        $carCapacity = $spots->where('type', SpotType::Car)->count();

        $availableMotorcycle = $availableSpots->where('type', SpotType::Motorcycle)->count();
        $availableCar = $availableSpots->where('type', SpotType::Car)->count();

        $occupiedMotorcycle = $occupiedSpots->where('type', SpotType::Motorcycle)->count();
        $occupiedCar = $occupiedSpots->where('type', SpotType::Car)->count();

        $availableCarSpots = $availableSpots->where('type', SpotType::Car);

        $vanWindows = $availableCarSpots
            ->groupBy('section_id')
            ->sum(fn ($sectionSpots) => $this->spotFinder->countConsecutiveWindows($sectionSpots->values(), 3));

        return new AvailabilityResult(
            parkingLotId: $parkingLot->id,
            capacity: [
                'motorcycle' => $motorcycleCapacity,
                'car' => $carCapacity,
                'total' => $spots->count(),
            ],
            availableBySpotType: [
                'motorcycle' => $availableMotorcycle,
                'car' => $availableCar,
            ],
            availableByVehicleType: [
                'motorcycle' => $availableMotorcycle + $availableCar,
                'car' => $availableCar,
                'van' => $vanWindows,
            ],
            occupied: [
                'motorcycle' => $occupiedMotorcycle,
                'car' => $occupiedCar,
            ],
        );
    }
}
