<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'plate_number',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function refuels()
    {
        return $this->hasMany(Refuel::class);
    }
}
