<?php

namespace App\Models;

use App\Enums\VehicleType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ParkingSession extends Model
{
    protected $fillable = [
        'parking_lot_id',
        'licence_plate',
        'vehicle_type',
        'parked_at',
        'unparked_at',
    ];

    protected $casts = [
        'vehicle_type' => VehicleType::class,
        'parked_at' => 'datetime',
        'unparked_at' => 'datetime',
    ];

    public function parkingLot(): BelongsTo
    {
        return $this->belongsTo(ParkingLot::class);
    }

    public function parkingSpots(): BelongsToMany
    {
        return $this->belongsToMany(ParkingSpot::class, 'parking_session_spots');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->whereNull('unparked_at');
    }

    public function isActive(): bool
    {
        return $this->unparked_at === null;
    }
}
