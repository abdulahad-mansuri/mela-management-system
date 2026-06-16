<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ticket extends Model
{
    protected $fillable = [
        'ticket_number',
        'visitor_name',
        'price',
        'mela_id',
        'date',
    ];

    public function mela(): BelongsTo
    {
        return $this->belongsTo(Mela::class);
    }
}
