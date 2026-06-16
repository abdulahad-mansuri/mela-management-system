<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Expense extends Model
{
    protected $fillable = [
        'title',
        'category',
        'amount',
        'expense_date',
        'mela_id',
        'description',
    ];

    public function mela(): BelongsTo
    {
        return $this->belongsTo(Mela::class);
    }
}
