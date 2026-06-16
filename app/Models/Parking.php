<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Parking extends Model
{
    protected $fillable = [
        'vehicle_number',
        'vehicle_type',
        'entry_time',
        'exit_time',
        'fee',
    ];
}
