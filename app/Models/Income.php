<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Income extends Model
{
    protected $fillable = [
        'title',
        'source',
        'amount',
        'income_date',
        'mela_id',
        'description',
    ];

    public function mela(): BelongsTo
    {
        return $this->belongsTo(Mela::class);
    }
}
