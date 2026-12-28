<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Showtime extends Model
{
    use HasFactory;

    protected $fillable = [
        'movie_id',
        'screen_id',
        'starts_at',
        'ends_at',
        'price',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'price' => 'decimal:2',
        ];
    }

    // A showtime belongs to one movie.
    public function movie(): BelongsTo
    {
        return $this->belongsTo(Movie::class);
    }

    // A showtime takes place in one screen.
    public function screen(): BelongsTo
    {
        return $this->belongsTo(Screen::class);
    }

    // A showtime can have multiple reservations.
    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    // A showtime can have multiple seat allocations.
    public function reservationSeats(): HasMany
    {
        return $this->hasMany(ReservationSeat::class);
    }
}