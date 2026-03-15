<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class Movie extends Model
{
    public function rentalItems(): HasMany
    {
        return $this->hasMany(RentalItem::class);
    }
    
    public function genres(): BelongsToMany
    {
        return $this->belongsToMany(Genre::class, 'movie_genres')->withTimestamps();
    }

    public function formatGenres(): string
    {
        return implode(', ', $this->genres->pluck('name')->toArray());
    }
}
