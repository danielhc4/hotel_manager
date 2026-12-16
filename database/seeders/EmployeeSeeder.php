<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Depende de los registros creados por DepartmentSeeder.
     * El orden de creación define los IDs usados por ChecklistSeeder, ChecklistNotesSeeder y AttendanceSeeder.
     */
    public function run(): void
    {
        // 1. Turno matutino de lunes a viernes
        Employee::create([
            'first_name' => 'Sofía',
            'middle_name' => 'Isabel',
            'paternal_surename' => 'Luna',
            'maternal_surename' => 'García',
            'company_employee_id' => '0000101',
            'departments_id' => 1,
            'phone' => '4411234567',
            'address' => 'Av. Benito Juárez no. 12, Col. Centro',
            'state' => 'ACTIVE',
            'salary' => 9500.00,
            ...$this->weeklySchedule('08:00', '16:00', ['saturday', 'sunday']),
        ]);

        // 2. Lunes a viernes de 09:00 a 17:00
        Employee::create([
            'first_name' => 'Jorge',
            'middle_name' => null,
            'paternal_surename' => 'Ríos',
            'maternal_surename' => 'Hernández',
            'company_employee_id' => '0000102',
            'departments_id' => 1,
            'phone' => '4412345678',
            'address' => 'Calle Morelos no. 45, Col. San José',
            'state' => 'ON_VACATIONS',
            'salary' => 9500.00,
            ...$this->weeklySchedule('09:00', '17:00', ['saturday', 'sunday']),
        ]);

        // 3. Turno vespertino de martes a sábado
        Employee::create([
            'first_name' => 'Héctor',
            'middle_name' => 'Manuel',
            'paternal_surename' => 'Mora',
            'maternal_surename' => 'Sánchez',
            'company_employee_id' => '0000103',
            'departments_id' => 4,
            'phone' => '4413456789',
            'address' => 'Calle Hidalgo no. 8, Col. La Loma',
            'state' => 'ABSENT',
            'salary' => 8200.00,
            ...$this->weeklySchedule('14:00', '22:00', ['sunday', 'monday']),
        ]);

        // 4. Turno nocturno de domingo a jueves
        Employee::create([
            'first_name' => 'Gabriela',
            'middle_name' => null,
            'paternal_surename' => 'Peña',
            'maternal_surename' => 'Ortiz',
            'company_employee_id' => '0000104',
            'departments_id' => 1,
            'phone' => '4414567890',
            'address' => 'Privada Allende no. 3, Col. El Mirador',
            'state' => 'ACTIVE',
            'salary' => 10500.00,
            ...$this->weeklySchedule('22:00', '06:00', ['friday', 'saturday']),
        ]);

        // 5. Jefa de turno, lunes a sábado
        Employee::create([
            'first_name' => 'Carmen',
            'middle_name' => 'Lucía',
            'paternal_surename' => 'Molina',
            'maternal_surename' => 'Ramírez',
            'company_employee_id' => '0000105',
            'departments_id' => 3,
            'phone' => '4415678901',
            'address' => 'Av. Revolución no. 210, Col. Las Flores',
            'state' => 'ON_VACATIONS',
            'salary' => 14000.00,
            ...$this->weeklySchedule('07:00', '15:00', ['sunday']),
        ]);

        // 6. Fines de semana
        Employee::create([
            'first_name' => 'Esteban',
            'middle_name' => null,
            'paternal_surename' => 'Vidal',
            'maternal_surename' => 'Cruz',
            'company_employee_id' => '0000106',
            'departments_id' => 4,
            'phone' => '4416789012',
            'address' => 'Calle Zaragoza no. 77, Col. Centro',
            'state' => 'ABSENT',
            'salary' => 6800.00,
            ...$this->weeklySchedule('08:00', '20:00', ['monday', 'tuesday', 'wednesday', 'thursday', 'friday']),
        ]);
    }

    /**
     * Genera el horario semanal con la misma entrada y salida para cada día laboral.
     * Los días de descanso quedan con entrada y salida en NULL.
     *
     * @param  array<int, string>  $restDays
     * @return array<string, string|null>
     */
    private function weeklySchedule(string $entry, string $ending, array $restDays = []): array
    {
        $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];

        return collect($days)
            ->flatMap(fn (string $day): array => in_array($day, $restDays, true)
                ? ["{$day}_entry" => null, "{$day}_ending" => null]
                : ["{$day}_entry" => $entry, "{$day}_ending" => $ending])
            ->all();
    }
}
