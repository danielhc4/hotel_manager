<?php

namespace Database\Seeders;

use App\Models\ChecklistNotes;
use Illuminate\Database\Seeder;

class ChecklistNotesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Depende de los registros creados por ChecklistSeeder y EmployeeSeeder.
     */
    public function run(): void
    {
        ChecklistNotes::create([
            'checklist_id' => 1,
            'employees_id' => 1,
            'note' => 'Todas las luces del pasillo principal quedaron apagadas.',
        ]);

        ChecklistNotes::create([
            'checklist_id' => 1,
            'employees_id' => 2,
            'note' => 'Se detectó un foco fundido en la recepción, se reportó a mantenimiento.',
        ]);

        ChecklistNotes::create([
            'checklist_id' => 2,
            'employees_id' => 2,
            'note' => 'Revisión completada sin incidencias.',
        ]);

        ChecklistNotes::create([
            'checklist_id' => 3,
            'employees_id' => 3,
            'note' => 'El carrito de servicio tiene una rueda floja.',
        ]);

        // Nota sin empleado asociado
        ChecklistNotes::create([
            'checklist_id' => 4,
            'note' => 'Pendiente programar la limpieza del departamento.',
        ]);
    }
}
