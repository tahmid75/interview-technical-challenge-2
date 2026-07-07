<?php

namespace Database\Seeders;

use App\Actions\ProvisionParkingLotAction;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        app(ProvisionParkingLotAction::class)->execute('Downtown Garage');
    }
}
