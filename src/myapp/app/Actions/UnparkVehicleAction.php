<?php

namespace App\Actions;

use App\Exceptions\VehicleNotParkedException;
use App\Models\ParkingLot;
use App\Models\ParkingSession;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class UnparkVehicleAction
{
    /**
     * @return Collection<int, string>
     */
    public function execute(ParkingLot $parkingLot, string $licencePlate): Collection
    {
        $session = ParkingSession::query()
            ->where('parking_lot_id', $parkingLot->id)
            ->where('licence_plate', $licencePlate)
            ->active()
            ->with('parkingSpots')
            ->first();

        if ($session === null) {
            throw new VehicleNotParkedException($licencePlate);
        }

        return DB::transaction(function () use ($session) {
            $spotLabels = $session->parkingSpots->pluck('label');

            $session->parkingSpots()->detach();
            $session->update(['unparked_at' => now()]);

            return $spotLabels;
        });
    }
}
