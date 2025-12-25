<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Refuel extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'vehicle_id',
        'fuel_type_id',
        'spbu',
        'filled_at',
        'odometer',
        'price_per_liter',
        'liters',
        'total_price',
        'receipt_path',
        'ocr_text',
    ];

    protected $casts = [
        'filled_at' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function fuelType()
    {
        return $this->belongsTo(FuelType::class);
    }
}
