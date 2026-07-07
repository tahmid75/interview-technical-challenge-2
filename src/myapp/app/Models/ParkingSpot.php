<?php

namespace App\Models;

use App\Enums\SpotType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ParkingSpot extends Model
{
    protected $fillable = [
        'parking_lot_id',
        'section_id',
        'type',
        'position',
        'label',
    ];

    protected $casts = [
        'type' => SpotType::class,
        'position' => 'integer',
    ];

    public function parkingLot(): BelongsTo
    {
        return $this->belongsTo(ParkingLot::class);
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }

    public function parkingSessions(): BelongsToMany
    {
        return $this->belongsToMany(ParkingSession::class, 'parking_session_spots');
    }

    public function scopeAvailable(Builder $query): Builder
    {
        return $query->whereDoesntHave('parkingSessions', function (Builder $sessionQuery) {
            $sessionQuery->whereNull('unparked_at');
        });
    }

    public function scopeOfType(Builder $query, SpotType $type): Builder
    {
        return $query->where('type', $type->value);
    }

    public function isOccupied(): bool
    {
        return $this->parkingSessions()
            ->whereNull('unparked_at')
            ->exists();
    }
}
