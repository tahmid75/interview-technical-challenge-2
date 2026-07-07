<?php

namespace Tests;

use App\Actions\ProvisionParkingLotAction;
use App\Models\ParkingLot;

trait CreatesParkingLot
{
    protected function createParkingLot(string $name = 'Test Lot'): ParkingLot
    {
        return app(ProvisionParkingLotAction::class)->execute($name);
    }
}
