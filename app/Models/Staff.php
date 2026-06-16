<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    // Explicitly set table name since plural of staff is staffs in our migration
    protected $table = 'staffs';

    protected $fillable = [
        'name',
        'mobile',
        'address',
        'designation',
        'salary',
        'joining_date',
        'status',
    ];
}
