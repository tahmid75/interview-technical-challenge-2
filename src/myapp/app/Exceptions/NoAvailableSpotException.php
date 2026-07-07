<?php

namespace App\Exceptions;

use Exception;

class NoAvailableSpotException extends Exception
{
    public function __construct(string $message = 'No eligible parking spot is available.')
    {
        parent::__construct($message);
    }
}
