<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\FuelType;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. User demo untuk login cepat
        // email: test@example.com
        // password: password
        User::factory()->create([
            'name'  => 'Demo User',
            'email' => 'test@example.com',
        ]);

        // 2. Seed data jenis BBM
        $fuelTypes = [
            // Pertamina
            ['spbu' => 'Pertamina', 'name' => 'Pertalite',        'price_per_liter' => 10000],
            ['spbu' => 'Pertamina', 'name' => 'Pertamax',         'price_per_liter' => 13500],
            ['spbu' => 'Pertamina', 'name' => 'Pertamax Green',   'price_per_liter' => 14000],
            ['spbu' => 'Pertamina', 'name' => 'Pertamax Turbo',   'price_per_liter' => 15000],
            ['spbu' => 'Pertamina', 'name' => 'Biosolar',         'price_per_liter' => 6800],
            ['spbu' => 'Pertamina', 'name' => 'Dexlite',          'price_per_liter' => 14500],
            ['spbu' => 'Pertamina', 'name' => 'Pertamina Dex',    'price_per_liter' => 16500],

            // Shell
            ['spbu' => 'Shell',     'name' => 'Super',            'price_per_liter' => 14000],
            ['spbu' => 'Shell',     'name' => 'V Power',          'price_per_liter' => 15500],
            ['spbu' => 'Shell',     'name' => 'V Power Nitro+',   'price_per_liter' => 16500],
            ['spbu' => 'Shell',     'name' => 'V Power Diesel',   'price_per_liter' => 18000],

            // Vivo
            ['spbu' => 'Vivo',      'name' => 'Revvo 90',         'price_per_liter' => 9000],
            ['spbu' => 'Vivo',      'name' => 'Revvo 92',         'price_per_liter' => 12000],
            ['spbu' => 'Vivo',      'name' => 'Revvo 95',         'price_per_liter' => 14500],
            ['spbu' => 'Vivo',      'name' => 'Diesel Primus Plus','price_per_liter' => 17500],

            // BP
            ['spbu' => 'BP',        'name' => 'BP 92',            'price_per_liter' => 12000],
            ['spbu' => 'BP',        'name' => 'BP Ultimate',      'price_per_liter' => 15000],
            ['spbu' => 'BP',        'name' => 'BP Diesel',        'price_per_liter' => 17000],
        ];

        foreach ($fuelTypes as $data) {
            FuelType::updateOrCreate(
                [
                    'spbu' => $data['spbu'],
                    'name' => $data['name'],
                ],
                [
                    'price_per_liter' => $data['price_per_liter'],
                ]
            );
        }
    }
}
