<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mela extends Model
{
    protected $fillable = [
        'mela_name',
        'location',
        'organizer_name',
        'contact_number',
        'description',
        'start_date',
        'end_date',
        'status',
    ];

    public function shops(): HasMany
    {
        return $this->hasMany(Shop::class);
    }

    public function chakdoles(): HasMany
    {
        return $this->hasMany(Chakdole::class);
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class);
    }

    public function incomes(): HasMany
    {
        return $this->hasMany(Income::class);
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }
}

