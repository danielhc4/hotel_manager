<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Employee;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;

class AttendanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Depende de los registros creados por EmployeeSeeder. Las fechas se toman de los últimos
     * días laborales de cada empleado, así nunca caen en uno de sus días de descanso.
     */
    public function run(): void
    {
        // Lavandería — Sofía: jornada completa de 08:00 a 16:00
        foreach ([2, 1] as $workdaysAgo) {
            $this->createAttendance(1, $workdaysAgo, '08:00', '16:00');
        }

        // Lavandería — Jorge: entrada con retardo
        $this->createAttendance(2, 1, '09:25', '17:00');

        // Lavandería — Gabriela: turno nocturno que termina al día siguiente
        $this->createAttendance(4, 1, '22:00', '06:00');

        // Auxiliar — Héctor: turno vespertino completo y otro con salida anticipada
        $this->createAttendance(3, 2, '14:00', '22:00');
        $this->createAttendance(3, 1, '14:00', '19:30');

        // Jefe de turno — Carmen: jornada de 07:00 a 15:00, un día con horas extra
        foreach ([3, 2, 1] as $workdaysAgo) {
            $this->createAttendance(5, $workdaysAgo, '07:00', $workdaysAgo === 2 ? '17:00' : '15:00');
        }

        // Auxiliar — Esteban: jornada de fin de semana (último sábado y domingo)
        foreach ([2, 1] as $workdaysAgo) {
            $this->createAttendance(6, $workdaysAgo, '08:00', '20:00');
        }
    }

    /**
     * Registra la asistencia del empleado en su n-ésimo día laboral anterior a hoy, con el horario
     * que tiene asignado ese día. Si la hora de salida es menor que la de entrada, pasa al día siguiente.
     */
    private function createAttendance(int $employeeId, int $workdaysAgo, string $realEntry, string $realEnding): void
    {
        $employee = Employee::findOrFail($employeeId);
        $shiftDate = $this->previousWorkday($employee, $workdaysAgo);
        $day = strtolower($shiftDate->englishDayOfWeek);

        [$shiftEntry, $shiftEnding] = $this->timeRange($shiftDate, $employee->{"{$day}_entry"}, $employee->{"{$day}_ending"});
        [$entry, $ending] = $this->timeRange($shiftDate, $realEntry, $realEnding);

        Attendance::create([
            'employees_id' => $employee->id,
            'employee_shift_entry' => $shiftEntry,
            'employee_shift_ending' => $shiftEnding,
            'real_entry' => $entry,
            'real_ending' => $ending,
        ]);
    }

    /**
     * Devuelve el n-ésimo día anterior a hoy en el que el empleado trabaja (entrada y salida no nulas).
     */
    private function previousWorkday(Employee $employee, int $workdaysAgo): CarbonImmutable
    {
        $date = CarbonImmutable::today();

        while ($workdaysAgo > 0) {
            $date = $date->subDay();
            $day = strtolower($date->englishDayOfWeek);

            if ($employee->{"{$day}_entry"} !== null && $employee->{"{$day}_ending"} !== null) {
                $workdaysAgo--;
            }
        }

        return $date;
    }

    /**
     * @return array{0: CarbonImmutable, 1: CarbonImmutable}
     */
    private function timeRange(CarbonImmutable $date, string $entryTime, string $endingTime): array
    {
        $entry = $date->setTimeFromTimeString($entryTime);
        $ending = $date->setTimeFromTimeString($endingTime);

        return [$entry, $ending->lessThanOrEqualTo($entry) ? $ending->addDay() : $ending];
    }
}
