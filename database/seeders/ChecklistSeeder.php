<?php

namespace Database\Seeders;

use App\Models\Checklist;
use Illuminate\Database\Seeder;

class ChecklistSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Depende de los registros creados por ActivitySeeder y EmployeeSeeder.
     */
    public function run(): void
    {
        // Actividad diaria completada por el empleado 1 sin recordatorio
        Checklist::create([
            'activities_id' => 1,
            'employees_id' => 1,
            'completed' => true,
        ]);

        // Actividad diaria de las 13:00 completada por el empleado 2
        Checklist::create([
            'activities_id' => 2,
            'employees_id' => 2,
            'completed' => true,
        ]);

        // Actividad semanal con recordatorio para el día siguiente
        Checklist::create([
            'activities_id' => 4,
            'employees_id' => 3,
            'reminder' => now()->addDay()->setTime(9, 0),
        ]);

        // Actividad mensual sin empleado asignado, con recordatorio
        Checklist::create([
            'activities_id' => 8,
            'reminder' => now()->addDays(3)->setTime(10, 0),
        ]);
    }
}
