<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Chakdole extends Model
{
    protected $fillable = [
        'ride_name',
        'image',
        'owner_name',
        'mobile',
        'ride_type',
        'category',
        'total_seats',
        'ticket_price',
        'waiting_time',
        'daily_rent',
        'electricity_charge',
        'setup_date',
        'removal_date',
        'mela_id',
        'status',
        'description',
    ];

    public function mela(): BelongsTo
    {
        return $this->belongsTo(Mela::class);
    }
}
