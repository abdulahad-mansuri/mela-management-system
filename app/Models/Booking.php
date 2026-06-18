<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    protected $fillable = [
        'booking_id',
        'mela_id',
        'visitor_name',
        'mobile',
        'booking_date',
        'total_amount',
        'transaction_id',
        'payment_screenshot',
        'status',
        'payment_status',
        'booking_status',
        'rejection_reason',
        'ride_ids',
        'ticket_number',
    ];

    protected $casts = [
        'ride_ids' => 'array',
        'booking_date' => 'date',
    ];

    public function mela(): BelongsTo
    {
        return $this->belongsTo(Mela::class);
    }
}
