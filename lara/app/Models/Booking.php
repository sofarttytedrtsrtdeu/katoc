<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    protected $fillable = [
        'fio',
        'phone',
        'hours',
        'with_skates',
        'skate_id',
        'total_amount',
        'entry_paid',
        'skates_paid'
    ];

    protected $casts = [
        'with_skates' => 'boolean',
        'entry_paid' => 'boolean',
        'skates_paid' => 'boolean'
    ];

    public function skate(): BelongsTo
    {
        return $this->belongsTo(Skate::class);
    }
}