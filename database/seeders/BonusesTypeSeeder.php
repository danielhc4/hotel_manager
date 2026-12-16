<?php

namespace Database\Seeders;

use App\Models\BonusesType;
use Illuminate\Database\Seeder;

class BonusesTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        BonusesType::create([
            'name' => 'Puntualidad',
            'amount' => 500.00,
        ]);

        BonusesType::create([
            'name' => 'Asistencia perfecta',
            'amount' => 750.00,
        ]);

        BonusesType::create([
            'name' => 'Productividad',
            'amount' => 1000.00,
        ]);

        BonusesType::create([
            'name' => 'Despensa',
            'amount' => 1200.00,
        ]);

        BonusesType::create([
            'name' => 'Horas extra',
            'amount' => 350.00,
        ]);
    }
}
