<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;

class VehicleSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first(); // demo

        if (! $user) {
            return;
        }

        Vehicle::firstOrCreate([
            'user_id' => $user->id,
            'name' => 'Motor Harian',
            'plate_number' => 'B 1234 XX',
        ]);
    }
}
