<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class RentalItem extends Model
{
    protected $fillable = ['rental_id', 'movie_id', 'quantity', 'daily_rate'];
    
    use HasFactory;
    
    public function rental(): BelongsTo
    {
        return $this->belongsTo(Rental::class);
    }

    public function movie(): BelongsTo
    {
        return $this->belongsTo(Movie::class);
    }
}
