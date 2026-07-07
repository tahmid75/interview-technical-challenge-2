<?php

namespace App\Http\Resources;

use App\DTOs\ParkVehicleResult;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin ParkVehicleResult */
class ParkingSessionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        /** @var ParkVehicleResult $result */
        $result = $this->resource;

        return [
            'session_id' => $result->session->id,
            'licence_plate' => $result->session->licence_plate,
            'vehicle_type' => $result->session->vehicle_type->value,
            'spots' => $result->spotLabels->values()->all(),
            'section' => $result->sectionName,
            'parked_at' => $result->session->parked_at->toIso8601String(),
        ];
    }
}
