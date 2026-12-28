<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Screen extends Model
{
    use HasFactory;

    protected $fillable = [
        'cinema_id',
        'name',
        'capacity',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'capacity' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    // A screen belongs to one cinema.
    public function cinema(): BelongsTo
    {
        return $this->belongsTo(Cinema::class);
    }

    // A screen contains multiple seats.
    public function seats(): HasMany
    {
        return $this->hasMany(Seat::class);
    }

    // A screen can host multiple showtimes.
    public function showtimes(): HasMany
    {
        return $this->hasMany(Showtime::class);
    }
}