<?php

namespace App\DTOs;

readonly class AvailabilityResult
{
    public function __construct(
        public int $parkingLotId,
        public array $capacity,
        public array $availableBySpotType,
        public array $availableByVehicleType,
        public array $occupied,
    ) {
    }
}
