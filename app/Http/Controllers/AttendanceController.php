<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use SimpleXMLElement;
use Throwable;
use ZipArchive;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        if ($request->wantsJson()) {
            $filters = $request->validate([
                'date_from' => ['nullable', 'date_format:Y-m-d'],
                'date_to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:date_from'],
                'employees_id' => ['nullable', 'integer'],
                'departments_id' => ['nullable', 'integer'],
            ], [
                'date_to.after_or_equal' => 'La fecha final debe ser igual o posterior a la fecha inicial.',
            ]);

            $attendance = Attendance::with([
                'employee.department',
            ])
                ->when($filters['date_from'] ?? null, fn ($query, string $dateFrom) => $query->whereRaw(
                    'COALESCE(real_entry, employee_shift_entry, real_ending) >= ?',
                    ["{$dateFrom} 00:00:00"],
                ))
                ->when($filters['date_to'] ?? null, fn ($query, string $dateTo) => $query->whereRaw(
                    'COALESCE(real_entry, employee_shift_entry, real_ending) <= ?',
                    ["{$dateTo} 23:59:59"],
                ))
                ->when($filters['employees_id'] ?? null, fn ($query, int $employeeId) => $query->where('employees_id', $employeeId))
                ->when($filters['departments_id'] ?? null, fn ($query, int $departmentId) => $query->whereHas(
                    'employee',
                    fn ($employee) => $employee->where('departments_id', $departmentId),
                ))
                ->orderByRaw('COALESCE(real_entry, employee_shift_entry, real_ending) DESC')
                ->orderByDesc('id')
                ->paginate(15);

            return response()->json($attendance);
        }

        return view('attandance');
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'int'],
            'employees_id' => ['required', 'integer'],
            'real_entry' => ['required', 'date_format:Y-m-d H:i:s'],
            'real_ending' => ['required', 'date_format:Y-m-d H:i:s'],
        ]);
        $department = Attendance::find($validated['id']);
        $department->update($validated);

        return response()->json($department, 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employees_id' => ['required', 'integer'],
            'real_entry' => ['required', 'date_format:Y-m-d H:i:s'],
            'real_ending' => ['required', 'date_format:Y-m-d H:i:s'],
        ]);
        $attendance = Attendance::create($validated);

        return response()->json($attendance, 200);
    }

    /**
     * Histórico paginado de asistencia de los empleados con entrada ya registrada, de la más reciente a la más antigua.
     */
    public function history(): JsonResponse
    {
        $attendance = Attendance::query()
            ->join('employees', 'attendance.employees_id', '=', 'employees.id')
            ->where('attendance.real_entry', '<=', now())
            ->select(
                'attendance.id AS attendance_id',
                'attendance.real_entry AS attendance_entry',
                'attendance.real_ending AS attendance_ending',
                'employees.id AS employees_id',
                'employees.first_name AS employees_first_name',
                'employees.middle_name AS employees_middle_name',
                'employees.paternal_surename AS employees_paternal_surename',
                'employees.maternal_surename AS employees_maternal_surename',
            )
            ->orderBy('attendance.real_entry', 'DESC')
            ->orderBy('attendance.id', 'DESC')
            ->paginate(10);

        return response()->json($attendance);
    }

    public function getAttendanceEmployee(Request $request)
    {
        $start = $request->input('date').' 00:00:00';
        $end = $request->input('date').' 23:59:59';

        return Attendance::query()
            ->where('employees_id', '=', $request->input('employees_id'))
            ->whereBetween('real_entry', [$start, $end])
            ->get();
    }

    /**
     * Importa el archivo de entradas y salidas del checador: el reporte de Excel (.xlsx)
     * o el registro crudo del reloj (.dat, attlog).
     *
     * Cada checada se clasifica como entrada o salida según qué tan cerca esté del horario
     * (_entry / _ending) del empleado para ese día de la semana, y se agrupa en un registro
     * de asistencia por empleado y turno.
     */
    public function upload(Request $request): JsonResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'extensions:xlsx,dat', 'max:10240'],
        ], [
            'file.extensions' => 'El archivo debe ser un reporte de Excel (.xlsx) o el registro del checador (.dat).',
        ]);

        $file = $request->file('file');
        $punches = strtolower($file->getClientOriginalExtension()) === 'dat'
            ? $this->readAttlogPunches($file->getRealPath())
            : $this->readSpreadsheetPunches($file->getRealPath());

        $employees = Employee::query()
            ->whereNotNull('company_employee_id')
            ->get()
            ->keyBy(fn (Employee $employee): string => $this->normalizeCompanyEmployeeId($employee->company_employee_id));

        $skipped = [];
        $shifts = [];

        foreach ($punches as $rowNumber => ['user_id' => $userId, 'time' => $time]) {
            $companyEmployeeId = $this->normalizeCompanyEmployeeId($userId);
            $punch = $this->parsePunchTime($time);

            if ($companyEmployeeId === '' && $punch === null) {
                continue;
            }

            if ($punch === null) {
                $skipped[] = ['row' => $rowNumber, 'reason' => 'Fecha inválida'];

                continue;
            }

            $employee = $employees->get($companyEmployeeId);

            if ($employee === null) {
                $skipped[] = ['row' => $rowNumber, 'reason' => 'No existe un empleado con ID '.trim($userId)];

                continue;
            }

            $classification = $this->classifyPunch($employee, $punch);

            if ($classification === null) {
                $skipped[] = ['row' => $rowNumber, 'reason' => 'El empleado no tiene horario asignado para ese día'];

                continue;
            }

            ['type' => $type, 'shift_date' => $shiftDate] = $classification;
            $key = $employee->id.'|'.$shiftDate;
            $shifts[$key] ??= [
                'employees_id' => $employee->id,
                'employee_shift_entry' => $classification['shift_entry'],
                'employee_shift_ending' => $classification['shift_ending'],
                'real_entry' => null,
                'real_ending' => null,
            ];

            if ($type === 'entry') {
                $shifts[$key]['real_entry'] = min(array_filter([$shifts[$key]['real_entry'], $punch->toDateTimeString()]));
            } else {
                $shifts[$key]['real_ending'] = max(array_filter([$shifts[$key]['real_ending'], $punch->toDateTimeString()]));
            }
        }

        $created = 0;
        $updated = 0;

        foreach ($shifts as $shift) {
            $attendance = Attendance::query()
                ->where('employees_id', $shift['employees_id'])
                ->where(function ($query) use ($shift): void {
                    foreach (['real_entry', 'real_ending'] as $column) {
                        if ($shift[$column] !== null) {
                            $query->orWhere($column, $shift[$column]);
                        }
                    }
                })
                ->first();

            if ($attendance === null) {
                Attendance::create($shift);
                $created++;

                continue;
            }

            $attendance->fill(array_filter($shift));

            if ($attendance->isDirty()) {
                $attendance->save();
                $updated++;
            }
        }

        return response()->json([
            'created' => $created,
            'updated' => $updated,
            'skipped' => $skipped,
        ]);
    }

    /**
     * Determina si una checada es entrada o salida y a qué turno pertenece.
     *
     * Se evalúa el turno del mismo día y, solo si es nocturno, el del día anterior (cuya salida
     * cae en la fecha de la checada); se elige el horario programado más cercano. También devuelve
     * la entrada y salida programadas de ese turno según el _entry / _ending de su día de la semana.
     *
     * @return array{type: 'entry'|'ending', shift_date: string, shift_entry: string, shift_ending: string}|null
     */
    private function classifyPunch(Employee $employee, CarbonImmutable $punch): ?array
    {
        $best = null;

        foreach ([$punch->subDay()->startOfDay(), $punch->startOfDay()] as $shiftDate) {
            $day = strtolower($shiftDate->englishDayOfWeek);
            $entryTime = substr((string) $employee->{"{$day}_entry"}, 0, 8);
            $endingTime = substr((string) $employee->{"{$day}_ending"}, 0, 8);

            // Entrada y salida en NULL = día de descanso
            if ($entryTime === '' || $endingTime === '' || $entryTime === $endingTime) {
                continue;
            }

            $scheduledEntry = $shiftDate->setTimeFromTimeString($entryTime);
            $scheduledEnding = $shiftDate->setTimeFromTimeString($endingTime);

            if ($scheduledEnding->lessThanOrEqualTo($scheduledEntry)) {
                $scheduledEnding = $scheduledEnding->addDay();
            }

            $isPreviousDay = ! $shiftDate->isSameDay($punch);

            if ($isPreviousDay && $scheduledEnding->isSameDay($shiftDate)) {
                continue;
            }

            foreach (['entry' => $scheduledEntry, 'ending' => $scheduledEnding] as $type => $scheduled) {
                $distance = abs($punch->getTimestamp() - $scheduled->getTimestamp());

                if ($best === null || $distance < $best['distance']) {
                    $best = [
                        'type' => $type,
                        'shift_date' => $shiftDate->toDateString(),
                        'shift_entry' => $scheduledEntry->toDateTimeString(),
                        'shift_ending' => $scheduledEnding->toDateTimeString(),
                        'distance' => $distance,
                    ];
                }
            }
        }

        if ($best === null) {
            return null;
        }

        unset($best['distance']);

        return $best;
    }

    /**
     * El checador quita los ceros a la izquierda ("03") mientras que en la base se guardan ("0000003").
     */
    private function normalizeCompanyEmployeeId(string $companyEmployeeId): string
    {
        $trimmed = trim($companyEmployeeId);

        if ($trimmed === '') {
            return '';
        }

        $withoutZeros = ltrim($trimmed, '0');

        return $withoutZeros === '' ? '0' : $withoutZeros;
    }

    /**
     * Acepta "m/d/Y H:i:s" (formato del checador) o un número de serie de fecha de Excel.
     */
    private function parsePunchTime(string $value): ?CarbonImmutable
    {
        $value = trim($value);

        if ($value === '') {
            return null;
        }

        if (is_numeric($value)) {
            return CarbonImmutable::create(1899, 12, 30)->addSeconds((int) round((float) $value * 86400));
        }

        foreach (['m/d/Y H:i:s', 'm/d/Y H:i', 'Y-m-d H:i:s'] as $format) {
            try {
                $date = CarbonImmutable::createFromFormat($format, $value);
            } catch (Throwable) {
                continue;
            }

            if ($date !== null && $date->format($format) === $value) {
                return $date;
            }
        }

        return null;
    }

    /**
     * Checadas del reporte de Excel, tomadas de las columnas "ID de Usuario" y "Tiempo".
     *
     * @return array<int, array{user_id: string, time: string}> Indexado por número de fila.
     */
    private function readSpreadsheetPunches(string $path): array
    {
        $rows = $this->readSpreadsheetRows($path);
        $header = array_map(fn (string $value): string => mb_strtolower(trim($value)), $rows[0] ?? []);
        $userIdColumn = array_search('id de usuario', $header, true);
        $timeColumn = array_search('tiempo', $header, true);

        if ($userIdColumn === false || $timeColumn === false) {
            throw ValidationException::withMessages([
                'file' => 'El archivo debe contener las columnas "ID de Usuario" y "Tiempo".',
            ]);
        }

        $punches = [];

        foreach (array_slice($rows, 1, null, true) as $index => $row) {
            $punches[$index + 1] = ['user_id' => $row[$userIdColumn] ?? '', 'time' => $row[$timeColumn] ?? ''];
        }

        return $punches;
    }

    /**
     * Checadas del registro crudo del reloj (attlog): una por línea, separada por tabuladores,
     * con el ID de usuario y la fecha "Y-m-d H:i:s" en las dos primeras columnas.
     *
     * @return array<int, array{user_id: string, time: string}> Indexado por número de línea.
     */
    private function readAttlogPunches(string $path): array
    {
        $lines = file($path, FILE_IGNORE_NEW_LINES);

        if ($lines === false) {
            throw ValidationException::withMessages(['file' => 'No se pudo leer el archivo.']);
        }

        $punches = [];

        foreach ($lines as $index => $line) {
            $columns = explode("\t", rtrim($line, "\r"));

            if (trim($line) === '') {
                continue;
            }

            if (count($columns) < 2) {
                throw ValidationException::withMessages([
                    'file' => 'El archivo .dat no tiene el formato del checador (ID de usuario y fecha separados por tabuladores).',
                ]);
            }

            $punches[$index + 1] = ['user_id' => $columns[0], 'time' => $columns[1]];
        }

        return $punches;
    }

    /**
     * Lee la primera hoja de un archivo .xlsx y devuelve sus filas como arreglos de texto indexados por columna.
     *
     * @return array<int, array<int, string>>
     */
    private function readSpreadsheetRows(string $path): array
    {
        $zip = new ZipArchive;

        if ($zip->open($path) !== true) {
            throw ValidationException::withMessages(['file' => 'No se pudo abrir el archivo de Excel.']);
        }

        try {
            $sharedStrings = [];
            $sharedStringsXml = $zip->getFromName('xl/sharedStrings.xml');

            if ($sharedStringsXml !== false) {
                foreach ((new SimpleXMLElement($sharedStringsXml))->si as $item) {
                    $sharedStrings[] = $this->cellText($item);
                }
            }

            $sheetXml = $zip->getFromName($this->firstSheetPath($zip));

            if ($sheetXml === false) {
                throw ValidationException::withMessages(['file' => 'El archivo de Excel no contiene hojas.']);
            }

            $rows = [];

            foreach ((new SimpleXMLElement($sheetXml))->sheetData->row as $row) {
                $values = [];

                foreach ($row->c as $cell) {
                    $column = $this->columnIndex((string) $cell['r']);
                    $value = match ((string) $cell['t']) {
                        's' => $sharedStrings[(int) $cell->v] ?? '',
                        'inlineStr' => $this->cellText($cell->is),
                        default => (string) $cell->v,
                    };
                    $values[$column] = $value;
                }

                $rows[] = $values;
            }

            return $rows;
        } catch (ValidationException $exception) {
            throw $exception;
        } catch (Throwable) {
            throw ValidationException::withMessages(['file' => 'El archivo de Excel no tiene un formato válido.']);
        } finally {
            $zip->close();
        }
    }

    private function firstSheetPath(ZipArchive $zip): string
    {
        $workbookXml = $zip->getFromName('xl/workbook.xml');
        $relationshipsXml = $zip->getFromName('xl/_rels/workbook.xml.rels');

        if ($workbookXml !== false && $relationshipsXml !== false) {
            $workbook = new SimpleXMLElement($workbookXml);
            $sheet = $workbook->sheets->sheet[0] ?? null;
            $relationshipId = $sheet?->attributes('http://schemas.openxmlformats.org/officeDocument/2006/relationships')['id'];

            foreach ((new SimpleXMLElement($relationshipsXml))->Relationship as $relationship) {
                if ((string) $relationship['Id'] === (string) $relationshipId) {
                    $target = ltrim((string) $relationship['Target'], '/');

                    return str_starts_with($target, 'xl/') ? $target : 'xl/'.$target;
                }
            }
        }

        return 'xl/worksheets/sheet1.xml';
    }

    private function cellText(SimpleXMLElement $element): string
    {
        if (isset($element->t)) {
            return (string) $element->t;
        }

        $text = '';

        foreach ($element->r as $run) {
            $text .= (string) $run->t;
        }

        return $text;
    }

    /**
     * Convierte la referencia de celda ("C12") en índice de columna base cero.
     */
    private function columnIndex(string $reference): int
    {
        $letters = preg_replace('/[^A-Z]/', '', strtoupper($reference));
        $index = 0;

        foreach (str_split($letters) as $letter) {
            $index = $index * 26 + (ord($letter) - 64);
        }

        return $index - 1;
    }
}
