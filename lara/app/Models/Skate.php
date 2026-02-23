<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Skate extends Model
{
    protected $fillable = [
        'model',
        'size',
        'quantity'
    ];

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}