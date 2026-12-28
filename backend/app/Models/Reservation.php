<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'showtime_id',
        'booking_reference',
        'number_of_seats',
        'total_price',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'number_of_seats' => 'integer',
            'total_price' => 'decimal:2',
        ];
    }

    // A reservation belongs to one user.
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // A reservation belongs to one showtime.
    public function showtime(): BelongsTo
    {
        return $this->belongsTo(Showtime::class);
    }

    // A reservation contains multiple seat allocations.
    public function reservationSeats(): HasMany
    {
        return $this->hasMany(ReservationSeat::class);
    }
}
