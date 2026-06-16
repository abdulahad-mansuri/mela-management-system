<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shop extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'location',
        'size',
        'price',
        'status',
    ];

    public function allocations()
    {
        return $this->hasMany(Allocation::class);
    }
}