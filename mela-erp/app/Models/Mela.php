<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mela extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'location',
        'start_date',
        'end_date',
        'description',
    ];

    public function stalls()
    {
        return $this->hasMany(Stall::class);
    }

    public function visitors()
    {
        return $this->hasMany(Visitor::class);
    }

    public function reports()
    {
        return $this->hasMany(Report::class);
    }
}