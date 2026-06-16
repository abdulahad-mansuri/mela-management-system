<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Chakdole extends Model
{
    protected $fillable = [
        'ride_name',
        'owner_name',
        'mobile',
        'ride_type',
        'total_seats',
        'ticket_price',
        'daily_rent',
        'electricity_charge',
        'setup_date',
        'removal_date',
        'mela_id',
        'status',
    ];

    public function mela(): BelongsTo
    {
        return $this->belongsTo(Mela::class);
    }
}
