<?php

namespace App\Exceptions;

use Exception;

class VehicleNotParkedException extends Exception
{
    public function __construct(string $licencePlate)
    {
        parent::__construct("No active parking session found for licence plate {$licencePlate}.");
    }
}
