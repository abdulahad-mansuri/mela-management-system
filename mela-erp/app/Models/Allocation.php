<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Allocation extends Model
{
    use HasFactory;

    protected $fillable = [
        'shop_id',
        'stall_id',
        'mela_id',
        'allocated_at',
        'status',
    ];

    public function shop()
    {
        return $this->belongsTo(Shop::class);
    }

    public function stall()
    {
        return $this->belongsTo(Stall::class);
    }

    public function mela()
    {
        return $this->belongsTo(Mela::class);
    }
}