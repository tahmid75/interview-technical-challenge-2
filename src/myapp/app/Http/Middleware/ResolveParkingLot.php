<?php

namespace App\Http\Middleware;

use App\Models\ParkingLot;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolveParkingLot
{
    public function handle(Request $request, Closure $next): Response
    {
        $headerLotId = $request->header('X-Parking-Lot-Id');

        if ($headerLotId !== null && ! $request->route('parkingLot')) {
            $parkingLot = ParkingLot::query()->find($headerLotId);

            if ($parkingLot === null) {
                abort(404, 'Parking lot not found.');
            }

            $request->route()->setParameter('parkingLot', $parkingLot);
        }

        return $next($request);
    }
}
