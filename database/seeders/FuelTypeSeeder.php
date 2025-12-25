<?php

namespace Database\Seeders;

use App\Models\FuelType;
use Illuminate\Database\Seeder;

class FuelTypeSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // Pertamina
            ['brand' => 'PERTAMINA', 'name' => 'Pertalite',        'default_price' => 10000],
            ['brand' => 'PERTAMINA', 'name' => 'Pertamax',         'default_price' => 13500],
            ['brand' => 'PERTAMINA', 'name' => 'Pertamax Green',   'default_price' => 14000],
            ['brand' => 'PERTAMINA', 'name' => 'Pertamax Turbo',   'default_price' => 15500],
            ['brand' => 'PERTAMINA', 'name' => 'Biosolar',         'default_price' => 6800],
            ['brand' => 'PERTAMINA', 'name' => 'Dexlite',          'default_price' => 15000],
            ['brand' => 'PERTAMINA', 'name' => 'Pertamina Dex',    'default_price' => 16500],

            // Shell
            ['brand' => 'SHELL', 'name' => 'Shell Super',          'default_price' => 14500],
            ['brand' => 'SHELL', 'name' => 'V Power',              'default_price' => 15000],
            ['brand' => 'SHELL', 'name' => 'V Power Nitro+',       'default_price' => 16000],
            ['brand' => 'SHELL', 'name' => 'V Power Diesel',       'default_price' => 16000],

            // Vivo
            ['brand' => 'VIVO', 'name' => 'Revvo 90',              'default_price' => 9000],
            ['brand' => 'VIVO', 'name' => 'Revvo 92',              'default_price' => 12000],
            ['brand' => 'VIVO', 'name' => 'Revvo 95',              'default_price' => 14500],
            ['brand' => 'VIVO', 'name' => 'Diesel Primus Plus',    'default_price' => 16000],

            // BP
            ['brand' => 'BP', 'name' => 'BP 92',                   'default_price' => 12000],
            ['brand' => 'BP', 'name' => 'BP Ultimate',             'default_price' => 15000],
            ['brand' => 'BP', 'name' => 'BP Diesel',               'default_price' => 17000],
        ];

        foreach ($data as $row) {
            FuelType::updateOrCreate(
                ['brand' => $row['brand'], 'name' => $row['name']],
                ['default_price' => $row['default_price']]
            );
        }
    }
}
