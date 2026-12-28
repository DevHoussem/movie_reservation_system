<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReservationSeat extends Model
{
    use HasFactory;

    protected $fillable = [
        'reservation_id',
        'showtime_id',
        'seat_id',
    ];

    // An allocation belongs to one reservation.
    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    // An allocation belongs to one showtime.
    public function showtime(): BelongsTo
    {
        return $this->belongsTo(Showtime::class);
    }

    // An allocation refers to one physical seat.
    public function seat(): BelongsTo
    {
        return $this->belongsTo(Seat::class);
    }
}
