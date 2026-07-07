<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\JsonResponse;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });

        $this->renderable(function (NoAvailableSpotException $e): JsonResponse {
            return response()->json([
                'message' => $e->getMessage(),
                'error_code' => 'NO_AVAILABLE_SPOT',
            ], 409);
        });

        $this->renderable(function (VehicleAlreadyParkedException $e): JsonResponse {
            return response()->json([
                'message' => $e->getMessage(),
                'error_code' => 'VEHICLE_ALREADY_PARKED',
            ], 409);
        });

        $this->renderable(function (VehicleNotParkedException $e): JsonResponse {
            return response()->json([
                'message' => $e->getMessage(),
                'error_code' => 'VEHICLE_NOT_PARKED',
            ], 404);
        });
    }
}
