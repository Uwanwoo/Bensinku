<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FuelType extends Model
{
    use HasFactory;

    protected $fillable = [
        'spbu',   // contoh: Pertamina, Shell
        'name',   // contoh: Pertalite, Pertamax Turbo
    ];

    public function refuels()
    {
        return $this->hasMany(Refuel::class);
    }
}
