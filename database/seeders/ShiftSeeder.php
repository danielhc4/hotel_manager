<?php

namespace Database\Seeders;

use App\Models\Shift;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ShiftSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Shift::factory()->create([
            'name' => 'Primer turno día',
            'entry' => '09:00:00',
            'ending' => '15:00:00',
        ]);
        Shift::factory()->create([
            'name' => 'Segundo turno día',
            'entry' => '15:00:00',
            'ending' => '21:00:00',
        ]);
        Shift::factory()->create([
            'name' => 'Primer turno noche',
            'entry' => '21:00:00',
            'ending' => '05:00:00',
        ]);
    }
}
