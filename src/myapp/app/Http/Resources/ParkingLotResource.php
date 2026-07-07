<?php

namespace App\Http\Resources;

use App\Enums\SpotType;
use App\Models\ParkingLot;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin ParkingLot */
class ParkingLotResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $motorcycleSpots = $this->parkingSpots->where('type', SpotType::Motorcycle)->count();
        $carSpots = $this->parkingSpots->where('type', SpotType::Car)->count();

        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'sections' => $this->sections->map(fn ($section) => [
                'id' => $section->id,
                'name' => $section->name,
                'spot_count' => $section->parkingSpots->count(),
            ])->values(),
            'spot_counts' => [
                'motorcycle' => $motorcycleSpots,
                'car' => $carSpots,
                'total' => $this->parkingSpots->count(),
            ],
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
