<?php

namespace App\Http\Resources;

use App\DTOs\AvailabilityResult;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin AvailabilityResult */
class AvailabilityResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        /** @var AvailabilityResult $result */
        $result = $this->resource;

        return [
            'parking_lot_id' => $result->parkingLotId,
            'capacity' => $result->capacity,
            'available_by_spot_type' => $result->availableBySpotType,
            'available_by_vehicle_type' => $result->availableByVehicleType,
            'occupied' => $result->occupied,
        ];
    }
}
