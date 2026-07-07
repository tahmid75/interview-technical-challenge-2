<?php

namespace App\Actions;

use App\DTOs\ParkVehicleResult;
use App\Enums\SpotType;
use App\Enums\VehicleType;
use App\Exceptions\NoAvailableSpotException;
use App\Exceptions\VehicleAlreadyParkedException;
use App\Models\ParkingLot;
use App\Models\ParkingSession;
use App\Models\ParkingSpot;
use App\Services\ConsecutiveSpotFinder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ParkVehicleAction
{
    public function __construct(
        private readonly ConsecutiveSpotFinder $spotFinder,
    ) {
    }

    public function execute(ParkingLot $parkingLot, string $licencePlate, VehicleType $vehicleType): ParkVehicleResult
    {
        if ($this->hasActiveSession($parkingLot, $licencePlate)) {
            throw new VehicleAlreadyParkedException($licencePlate);
        }

        return DB::transaction(function () use ($parkingLot, $licencePlate, $vehicleType) {
            $spots = $this->reserveSpots($parkingLot, $vehicleType);

            if ($spots === null || $spots->isEmpty()) {
                throw new NoAvailableSpotException($this->noSpotMessage($vehicleType));
            }

            $session = ParkingSession::create([
                'parking_lot_id' => $parkingLot->id,
                'licence_plate' => $licencePlate,
                'vehicle_type' => $vehicleType,
                'parked_at' => now(),
            ]);

            $session->parkingSpots()->attach($spots->pluck('id'));

            $sectionName = $spots->first()->section->name;

            return new ParkVehicleResult(
                session: $session->load('parkingSpots.section'),
                spotLabels: $spots->pluck('label'),
                sectionName: $sectionName,
            );
        });
    }

    private function hasActiveSession(ParkingLot $parkingLot, string $licencePlate): bool
    {
        return ParkingSession::query()
            ->where('parking_lot_id', $parkingLot->id)
            ->where('licence_plate', $licencePlate)
            ->active()
            ->exists();
    }

    /**
     * @return Collection<int, ParkingSpot>|null
     */
    private function reserveSpots(ParkingLot $parkingLot, VehicleType $vehicleType): ?Collection
    {
        return match ($vehicleType) {
            VehicleType::Motorcycle => $this->reserveMotorcycleSpot($parkingLot),
            VehicleType::Car => $this->reserveSingleCarSpot($parkingLot),
            VehicleType::Van => $this->reserveVanSpots($parkingLot),
        };
    }

    /**
     * @return Collection<int, ParkingSpot>|null
     */
    private function reserveMotorcycleSpot(ParkingLot $parkingLot): ?Collection
    {
        $motorcycleSpot = $this->lockFirstAvailableSpot($parkingLot, SpotType::Motorcycle);

        if ($motorcycleSpot !== null) {
            return collect([$motorcycleSpot]);
        }

        $carSpot = $this->lockFirstAvailableSpot($parkingLot, SpotType::Car);

        return $carSpot !== null ? collect([$carSpot]) : null;
    }

    /**
     * @return Collection<int, ParkingSpot>|null
     */
    private function reserveSingleCarSpot(ParkingLot $parkingLot): ?Collection
    {
        $carSpot = $this->lockFirstAvailableSpot($parkingLot, SpotType::Car);

        return $carSpot !== null ? collect([$carSpot]) : null;
    }

    /**
     * @return Collection<int, ParkingSpot>|null
     */
    private function reserveVanSpots(ParkingLot $parkingLot): ?Collection
    {
        $sections = $parkingLot->sections()->with(['parkingSpots' => function ($query) {
            $query->ofType(SpotType::Car)->orderBy('position');
        }])->get();

        foreach ($sections as $section) {
            $availableSpots = ParkingSpot::query()
                ->where('section_id', $section->id)
                ->ofType(SpotType::Car)
                ->available()
                ->orderBy('position')
                ->lockForUpdate()
                ->get();

            $window = $this->spotFinder->findVanSpots($availableSpots);

            if ($window !== null) {
                return $window;
            }
        }

        return null;
    }

    private function lockFirstAvailableSpot(ParkingLot $parkingLot, SpotType $type): ?ParkingSpot
    {
        return ParkingSpot::query()
            ->where('parking_lot_id', $parkingLot->id)
            ->ofType($type)
            ->available()
            ->orderBy('id')
            ->lockForUpdate()
            ->first();
    }

    private function noSpotMessage(VehicleType $vehicleType): string
    {
        return match ($vehicleType) {
            VehicleType::Motorcycle => 'No motorcycle or car spot is available.',
            VehicleType::Car => 'No car spot is available.',
            VehicleType::Van => 'No consecutive car spots available for van.',
        };
    }
}
