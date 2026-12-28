<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Genre extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    // A genre can belong to multiple movies.
    public function movies(): BelongsToMany
    {
        return $this->belongsToMany(Movie::class);
    }
}
