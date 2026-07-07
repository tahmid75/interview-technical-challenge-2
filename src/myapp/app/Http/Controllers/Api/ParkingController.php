<?php

namespace App\Http\Controllers\Api;

use App\Actions\ParkVehicleAction;
use App\Actions\UnparkVehicleAction;
use App\Enums\VehicleType;
use App\Http\Controllers\Controller;
use App\Http\Requests\ParkVehicleRequest;
use App\Http\Requests\UnparkVehicleRequest;
use App\Http\Resources\AvailabilityResource;
use App\Http\Resources\ParkingSessionResource;
use App\Models\ParkingLot;
use App\Queries\GetAvailabilityQuery;
use Illuminate\Http\JsonResponse;

class ParkingController extends Controller
{
    public function park(
        ParkVehicleRequest $request,
        ParkingLot $parkingLot,
        ParkVehicleAction $parkVehicle,
    ): JsonResponse {
        $result = $parkVehicle->execute(
            $parkingLot,
            $request->validated('licence_plate'),
            VehicleType::from($request->validated('type')),
        );

        return (new ParkingSessionResource($result))
            ->response()
            ->setStatusCode(201);
    }

    public function unpark(
        UnparkVehicleRequest $request,
        ParkingLot $parkingLot,
        UnparkVehicleAction $unparkVehicle,
    ): JsonResponse {
        $freedSpots = $unparkVehicle->execute(
            $parkingLot,
            $request->validated('licence_plate'),
        );

        return response()->json([
            'licence_plate' => $request->validated('licence_plate'),
            'freed_spots' => $freedSpots->values()->all(),
        ]);
    }

    public function availability(
        ParkingLot $parkingLot,
        GetAvailabilityQuery $getAvailability,
    ): AvailabilityResource {
        return new AvailabilityResource($getAvailability->execute($parkingLot));
    }
}
