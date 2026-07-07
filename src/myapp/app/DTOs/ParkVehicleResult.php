<?php

namespace App\DTOs;

use App\Enums\VehicleType;
use App\Models\ParkingSession;
use Illuminate\Support\Collection;

readonly class ParkVehicleResult
{
    /**
     * @param  Collection<int, string>  $spotLabels
     */
    public function __construct(
        public ParkingSession $session,
        public Collection $spotLabels,
        public string $sectionName,
    ) {
    }
}
