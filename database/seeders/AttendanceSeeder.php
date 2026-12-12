<?php

namespace Database\Seeders;

use App\Models\Attendance;
use Illuminate\Database\Seeder;

class AttendanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Depende de los registros creados por EmployeeSeeder.
     */
    public function run(): void
    {
        // Lavandería — Sofía: jornada completa de 08:00 a 16:00
        foreach ([2, 1] as $daysAgo) {
            Attendance::create([
                'employees_id' => 1,
                'entry' => now()->subDays($daysAgo)->setTime(8, 0),
                'ending' => now()->subDays($daysAgo)->setTime(16, 0),
            ]);
        }

        // Lavandería — Jorge: entrada con retardo
        Attendance::create([
            'employees_id' => 2,
            'entry' => now()->subDays(2)->setTime(9, 25),
            'ending' => now()->subDays(2)->setTime(17, 0),
        ]);

        // Lavandería — Gabriela: turno nocturno que termina al día siguiente
        Attendance::create([
            'employees_id' => 4,
            'entry' => now()->subDays(2)->setTime(22, 0),
            'ending' => now()->subDay()->setTime(6, 0),
        ]);

        // Auxiliar — Héctor: turno vespertino completo y otro con salida anticipada
        Attendance::create([
            'employees_id' => 3,
            'entry' => now()->subDays(2)->setTime(14, 0),
            'ending' => now()->subDays(2)->setTime(22, 0),
        ]);
        Attendance::create([
            'employees_id' => 3,
            'entry' => now()->subDay()->setTime(14, 0),
            'ending' => now()->subDay()->setTime(19, 30),
        ]);

        // Jefe de turno — Carmen: jornada de 07:00 a 15:00, un día con horas extra
        foreach ([3, 2, 1] as $daysAgo) {
            Attendance::create([
                'employees_id' => 5,
                'entry' => now()->subDays($daysAgo)->setTime(7, 0),
                'ending' => now()->subDays($daysAgo)->setTime($daysAgo === 2 ? 17 : 15, 0),
            ]);
        }

        // Auxiliar — Esteban: jornada de fin de semana (último sábado y domingo)
        foreach ([now()->previous('Saturday'), now()->previous('Sunday')] as $weekendDay) {
            Attendance::create([
                'employees_id' => 6,
                'entry' => $weekendDay->copy()->setTime(8, 0),
                'ending' => $weekendDay->copy()->setTime(20, 0),
            ]);
        }
    }
}
