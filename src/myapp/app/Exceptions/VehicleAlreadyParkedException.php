<?php

namespace App\Exceptions;

use Exception;

class VehicleAlreadyParkedException extends Exception
{
    public function __construct(string $licencePlate)
    {
        parent::__construct("Vehicle with licence plate {$licencePlate} is already parked.");
    }
}
