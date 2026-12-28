<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Movie extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'duration',
        'release_date',
        'poster',
        'language',
        'age_rating',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'release_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    // A movie can have multiple genres.
    public function genres(): BelongsToMany
    {
        return $this->belongsToMany(Genre::class);
    }

    // A movie can have multiple showtimes.
    public function showtimes(): HasMany
    {
        return $this->hasMany(Showtime::class);
    }
}