<?php

namespace App\Http\Controllers\Api;

use App\Actions\ProvisionParkingLotAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\CreateParkingLotRequest;
use App\Http\Resources\ParkingLotResource;
use App\Models\ParkingLot;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ParkingLotController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $lots = ParkingLot::query()
            ->with(['sections.parkingSpots', 'parkingSpots'])
            ->orderBy('id')
            ->get();

        return ParkingLotResource::collection($lots);
    }

    public function store(
        CreateParkingLotRequest $request,
        ProvisionParkingLotAction $provisionParkingLot,
    ): JsonResponse {
        $parkingLot = $provisionParkingLot->execute($request->validated('name'));

        return (new ParkingLotResource($parkingLot))
            ->response()
            ->setStatusCode(201);
    }

    public function show(ParkingLot $parkingLot): ParkingLotResource
    {
        $parkingLot->load(['sections.parkingSpots', 'parkingSpots']);

        return new ParkingLotResource($parkingLot);
    }
}
