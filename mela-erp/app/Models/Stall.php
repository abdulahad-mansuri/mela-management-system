<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stall extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'location',
        'size',
        'price',
        'mela_id',
    ];

    public function mela()
    {
        return $this->belongsTo(Mela::class);
    }

    public function allocations()
    {
        return $this->hasMany(Allocation::class);
    }
}