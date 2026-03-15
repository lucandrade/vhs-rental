<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class Rental extends Model
{
    use HasFactory;

    protected $fillable = ['customer_id', 'rented_at', 'due_date', 'returned_at', 'total_price'];
    
    public function items(): HasMany
    {
        return $this->hasMany(RentalItem::class);
    }
    
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}
