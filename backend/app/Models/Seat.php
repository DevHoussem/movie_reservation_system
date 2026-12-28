<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Seat extends Model
{
    use HasFactory;

    protected $fillable = [
        'screen_id',
        'row',
        'number',
        'type',
    ];

    protected function casts(): array
    {
        return [
            'number' => 'integer',
        ];
    }

    // A seat belongs to one screen.
    public function screen(): BelongsTo
    {
        return $this->belongsTo(Screen::class);
    }

    // A seat can appear in multiple reservation allocations
    // across different showtimes.
    public function reservationSeats(): HasMany
    {
        return $this->hasMany(ReservationSeat::class);
    }
}