<?php

use App\Http\Controllers\Api\ParkingController;
use App\Http\Controllers\Api\ParkingLotController;
use Illuminate\Support\Facades\Route;

Route::get('/parking-lots', [ParkingLotController::class, 'index']);
Route::post('/parking-lots', [ParkingLotController::class, 'store']);

Route::middleware('parking.lot')->group(function () {
    Route::get('/parking-lots/{parkingLot}', [ParkingLotController::class, 'show']);
    Route::post('/parking-lots/{parkingLot}/park', [ParkingController::class, 'park']);
    Route::post('/parking-lots/{parkingLot}/unpark', [ParkingController::class, 'unpark']);
    Route::get('/parking-lots/{parkingLot}/availability', [ParkingController::class, 'availability']);
});
