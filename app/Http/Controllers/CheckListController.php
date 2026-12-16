<?php

namespace App\Http\Controllers;

use App\Models\Checklist;
use App\Models\ChecklistNotes;
use Carbon\Carbon;
use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckListController extends Controller
{

    public function index(Request $request)
    {
        $checklist = Checklist::query()
            ->leftJoin('activities', 'checklist.activities_id', '=', 'activities.id')
            ->select(
                'checklist.id AS checklist_id',
                'checklist.activities_id AS checklist_activities_id',
                'checklist.created_at AS checklist_created_at',
                'checklist.updated_at AS checklist_updated_at',
                'activities.id AS activities_id',
                'activities.name AS activities_name',
                'activities.description AS activities_description',
                'activities.frecuency AS activities_frecuency',
                'activities.weekdays AS activities_weekdays',
                'activities.start_time AS activities_start_time',
                'activities.start_month AS activities_start_month',
                'activities.is_active AS activities_is_active',
                'activities.employees_id AS activities_employees_id',
                'activities.shifts_id AS activities_shifts_id',
            )
            ->orderBy('checklist.created_at', 'ASC')
            ->get();
        if ($request->wantsJson()) {
            return response()->json($checklist);
        }

        return view('checklist');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'activities_id' => ['required', 'integer'],
            'notes' => ['required', 'string'],
        ]);
        $checklist = Checklist::create($validated);

        return response()->json($checklist, 200);
    }

    public function todayNotes()
    {
        $checklist = Checklist::query()
            ->whereDate('created_at', '<=', now()->toDateString())
            ->whereDate('created_at', '>=', now()->toDateString())
            ->get();

        return response()->json($checklist, 200);
    }

    /**
     * Recordatorios de actividades pendientes (sin notas) que vencieron en las últimas 24 horas o que aún no vencen.
     * Lo usa el aviso global de recordatorios para mostrar un toast cuando se cumple la fecha y hora.
     */
    public function reminders(): JsonResponse
    {
        $reminders = Checklist::query()
            ->join('activities', 'checklist.activities_id', '=', 'activities.id')
            ->whereNotNull('checklist.reminder')
            ->where('checklist.reminder', '>=', now()->subDay())
            ->where('activities.is_active', true)
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('checklist_notes')
                    ->whereColumn('checklist_notes.checklist_id', 'checklist.id');
            })
            ->select(
                'checklist.id AS checklist_id',
                'checklist.reminder AS checklist_reminder',
                'activities.name AS activities_name',
            )
            ->orderBy('checklist.reminder')
            ->get();

        return response()->json($reminders);
    }

    /**
     * Actividades pendientes (sin notas) del periodo actual de su frecuencia que aún no vencen, con la fecha y hora en que vencen.
     * Lo usa el aviso global para mostrar un toast unos minutos antes de que termine el periodo.
     */
    public function expiring(): JsonResponse
    {
        $now = CarbonImmutable::now();

        $expiring = Checklist::query()
            ->with('activity')
            ->whereHas('activity', fn ($query) => $query->where('is_active', true))
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('checklist_notes')
                    ->whereColumn('checklist_notes.checklist_id', 'checklist.id');
            })
            ->get()
            ->map(function (Checklist $checklist) use ($now): ?array {
                $period = $checklist->activity->currentPeriod($now);

                if ($period === null || $checklist->created_at->lt($period[0])) {
                    return null;
                }

                return [
                    'checklist_id' => $checklist->id,
                    'activities_name' => $checklist->activity->name,
                    'expires_at' => $period[1]->format('Y-m-d H:i:s'),
                ];
            })
            ->filter()
            ->sortBy('expires_at')
            ->values();

        return response()->json($expiring);
    }

    /**
     * Rango de fecha y hora en que se puede programar el recordatorio de un elemento de la checklist:
     * desde el siguiente minuto hasta el final del periodo actual de la frecuencia de su actividad.
     */
    public function reminderWindow(Checklist $checklist): JsonResponse
    {
        $window = $this->reminderWindowFor($checklist);

        return response()->json([
            'frequency' => $checklist->activity?->frecuency,
            'reminder' => $checklist->reminder,
            'available' => $window !== null,
            'min' => $window[0]?->format('Y-m-d\TH:i'),
            'max' => $window[1]?->format('Y-m-d\TH:i'),
        ]);
    }

    /**
     * Establece o cambia el recordatorio, siempre dentro del rango que permite la frecuencia de la actividad.
     */
    public function updateReminder(Request $request, Checklist $checklist): JsonResponse
    {
        $request->validate([
            'reminder' => ['required', 'date'],
        ], [
            'reminder.required' => 'Selecciona la fecha y hora del recordatorio.',
            'reminder.date' => 'La fecha y hora del recordatorio no es válida.',
        ]);

        $window = $this->reminderWindowFor($checklist);

        if ($window === null) {
            throw ValidationException::withMessages([
                'reminder' => 'Ya no es posible programar un recordatorio para esta actividad en su periodo actual.',
            ]);
        }

        [$min, $max] = $window;
        $reminder = CarbonImmutable::parse($request->input('reminder'))->startOfMinute();

        if ($reminder->lt($min) || $reminder->gt($max)) {
            throw ValidationException::withMessages([
                'reminder' => 'El recordatorio debe estar entre '.$min->format('d/m/Y H:i').' y '.$max->format('d/m/Y H:i').'.',
            ]);
        }

        $checklist->update(['reminder' => $reminder]);

        return response()->json($checklist->refresh());
    }

    /**
     * @return array{0: CarbonImmutable, 1: CarbonImmutable}|null Primer y último minuto permitidos, o null si no queda tiempo en el periodo
     */
    private function reminderWindowFor(Checklist $checklist): ?array
    {
        $now = CarbonImmutable::now();
        $period = $checklist->activity?->currentPeriod($now);

        if ($period === null) {
            return null;
        }

        $min = $now->addMinute()->startOfMinute();
        $max = $period[1]->startOfMinute();

        return $min->lte($max) ? [$min, $max] : null;
    }

    /**
     * Histórico paginado de actividades del checklist anteriores al día de hoy,
     * de la más reciente a la más antigua.
     */
    public function history(): JsonResponse
    {
        $checklist = Checklist::query()
            ->leftJoin('activities', 'checklist.activities_id', '=', 'activities.id')
            ->whereDate('checklist.created_at', '<', now()->toDateString())
            ->select(
                'checklist.id AS checklist_id',
                'checklist.created_at AS checklist_created_at',
                'activities.name AS activities_name',
                'activities.frecuency AS activities_frecuency',
            )
            ->selectSub(
                ChecklistNotes::query()
                    ->selectRaw('MIN(checklist_notes.created_at)')
                    ->whereColumn('checklist_notes.checklist_id', 'checklist.id'),
                'first_note_created_at'
            )
            ->orderBy('checklist.created_at', 'DESC')
            ->orderBy('checklist.id', 'DESC')
            ->paginate(10);

        return response()->json($checklist);
    }

    public function getTodayActivities(Request $request)
    {

        $checklist_pending = Checklist::query()
            ->leftJoin('activities', 'checklist.activities_id', '=', 'activities.id')
            ->leftJoin('employees', 'activities.employees_id', '=', 'employees.id')
            ->leftJoin('shifts', 'activities.shifts_id', '=', 'shifts.id')
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('checklist_notes')
                    ->whereColumn('checklist_notes.checklist_id', 'checklist.id');
            })
            ->whereDate('checklist.created_at', now()->toDateString())
            ->select(
                'checklist.id AS checklist_id',
                'checklist.activities_id AS checklist_activities_id',
                'checklist.created_at AS checklist_created_at',
                'checklist.updated_at AS checklist_updated_at',
                'checklist.reminder AS checklist_reminder',
                DB::raw('0 AS checklist_deleyed'),
                DB::raw('0 AS checklist_performed'),
                'activities.id AS activities_id',
                'activities.name AS activities_name',
                'activities.description AS activities_description',
                'activities.frecuency AS activities_frecuency',
                'activities.weekdays AS activities_weekdays',
                'activities.start_time AS activities_start_time',
                'activities.start_month AS activities_start_month',
                'activities.is_active AS activities_is_active',
                'activities.employees_id AS activities_employees_id',
                'activities.shifts_id AS activities_shifts_id',
                'employees.id AS employees_id',
                'employees.first_name AS employees_first_name',
                'employees.middle_name AS employees_middle_name',
                'employees.paternal_surename AS employees_paternal_surename',
                'employees.maternal_surename AS employees_maternal_surename',
                'employees.company_employee_id AS employees_company_employee_id',
                'employees.departments_id AS employees_departments_id',
                'employees.phone AS employees_phone',
                'employees.address AS employees_address',
                'employees.state AS employees_state',
                'shifts.id AS shifts_id',
                'shifts.entry AS shifts.entry',
            )
            ->orderBy('checklist.created_at', 'DESC');

        $checklist_performed = Checklist::query()
            ->leftJoin('activities', 'checklist.activities_id', '=', 'activities.id')
            ->leftJoin('employees', 'activities.employees_id', '=', 'employees.id')
            ->leftJoin('shifts', 'activities.shifts_id', '=', 'shifts.id')
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('checklist_notes')
                    ->whereColumn('checklist_notes.checklist_id', 'checklist.id');
            })
            ->whereDate('checklist.created_at', now()->toDateString())
            ->select(
                'checklist.id AS checklist_id',
                'checklist.activities_id AS checklist_activities_id',
                'checklist.created_at AS checklist_created_at',
                'checklist.updated_at AS checklist_updated_at',
                'checklist.reminder AS checklist_reminder',
                DB::raw('0 AS checklist_deleyed'),
                DB::raw('1 AS checklist_performed'),
                'activities.id AS activities_id',
                'activities.name AS activities_name',
                'activities.description AS activities_description',
                'activities.frecuency AS activities_frecuency',
                'activities.weekdays AS activities_weekdays',
                'activities.start_time AS activities_start_time',
                'activities.start_month AS activities_start_month',
                'activities.is_active AS activities_is_active',
                'activities.employees_id AS activities_employees_id',
                'activities.shifts_id AS activities_shifts_id',
                'employees.id AS employees_id',
                'employees.first_name AS employees_first_name',
                'employees.middle_name AS employees_middle_name',
                'employees.paternal_surename AS employees_paternal_surename',
                'employees.maternal_surename AS employees_maternal_surename',
                'employees.company_employee_id AS employees_company_employee_id',
                'employees.departments_id AS employees_departments_id',
                'employees.phone AS employees_phone',
                'employees.address AS employees_address',
                'employees.state AS employees_state',
                'shifts.id AS shifts_id',
                'shifts.entry AS shifts.entry',
            )
            ->orderBy('checklist.created_at', 'DESC');

        // 2. Checklist de fechas anteriores sin notas
        $checklist_previous_pending = Checklist::query()
            ->leftJoin('activities', 'checklist.activities_id', '=', 'activities.id')
            ->leftJoin('employees', 'activities.employees_id', '=', 'employees.id')
            ->leftJoin('shifts', 'activities.shifts_id', '=', 'shifts.id')
            ->whereDate('checklist.created_at', '<', Carbon::now()->subDay()->endOfDay()->toIso8601String())
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('checklist_notes')
                    ->whereColumn('checklist_notes.checklist_id', 'checklist.id');
            })
            ->select(
                'checklist.id AS checklist_id',
                'checklist.activities_id AS checklist_activities_id',
                'checklist.created_at AS checklist_created_at',
                'checklist.updated_at AS checklist_updated_at',
                'checklist.reminder AS checklist_reminder',
                DB::raw('1 AS checklist_deleyed'),
                DB::raw('0 AS checklist_performed'),
                'activities.id AS activities_id',
                'activities.name AS activities_name',
                'activities.description AS activities_description',
                'activities.frecuency AS activities_frecuency',
                'activities.weekdays AS activities_weekdays',
                'activities.start_time AS activities_start_time',
                'activities.start_month AS activities_start_month',
                'activities.is_active AS activities_is_active',
                'activities.employees_id AS activities_employees_id',
                'activities.shifts_id AS activities_shifts_id',
                'employees.id AS employees_id',
                'employees.first_name AS employees_first_name',
                'employees.middle_name AS employees_middle_name',
                'employees.paternal_surename AS employees_paternal_surename',
                'employees.maternal_surename AS employees_maternal_surename',
                'employees.company_employee_id AS employees_company_employee_id',
                'employees.departments_id AS employees_departments_id',
                'employees.phone AS employees_phone',
                'employees.address AS employees_address',
                'employees.state AS employees_state',
                'shifts.id AS shifts_id',
                'shifts.entry AS shifts_entry',
            )
            ->orderBy('checklist.created_at', 'DESC');

        // Checklist de fechas anteriores con notas y un recordatorio futuro; se muestran como programadas
        $checklist_previous_scheduled = Checklist::query()
            ->leftJoin('activities', 'checklist.activities_id', '=', 'activities.id')
            ->leftJoin('employees', 'activities.employees_id', '=', 'employees.id')
            ->leftJoin('shifts', 'activities.shifts_id', '=', 'shifts.id')
            ->whereDate('checklist.created_at', '<', now()->toDateString())
            ->where('checklist.reminder', '>', now())
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('checklist_notes')
                    ->whereColumn('checklist_notes.checklist_id', 'checklist.id');
            })
            ->select(
                'checklist.id AS checklist_id',
                'checklist.activities_id AS checklist_activities_id',
                'checklist.created_at AS checklist_created_at',
                'checklist.updated_at AS checklist_updated_at',
                'checklist.reminder AS checklist_reminder',
                DB::raw('0 AS checklist_deleyed'),
                DB::raw('1 AS checklist_performed'),
                'activities.id AS activities_id',
                'activities.name AS activities_name',
                'activities.description AS activities_description',
                'activities.frecuency AS activities_frecuency',
                'activities.weekdays AS activities_weekdays',
                'activities.start_time AS activities_start_time',
                'activities.start_month AS activities_start_month',
                'activities.is_active AS activities_is_active',
                'activities.employees_id AS activities_employees_id',
                'activities.shifts_id AS activities_shifts_id',
                'employees.id AS employees_id',
                'employees.first_name AS employees_first_name',
                'employees.middle_name AS employees_middle_name',
                'employees.paternal_surename AS employees_paternal_surename',
                'employees.maternal_surename AS employees_maternal_surename',
                'employees.company_employee_id AS employees_company_employee_id',
                'employees.departments_id AS employees_departments_id',
                'employees.phone AS employees_phone',
                'employees.address AS employees_address',
                'employees.state AS employees_state',
                'shifts.id AS shifts_id',
                'shifts.entry AS shifts_entry',
            )
            ->orderBy('checklist.created_at', 'DESC');

        // 3. Unión de ambos resultados
        $checklistt = $checklist_previous_pending
            ->unionAll($checklist_performed)
            ->unionAll($checklist_pending)
            ->unionAll($checklist_previous_scheduled)
            ->get();

        /*
        $checklistt = $checklist
            ->unionAll($checklistPrevious)
            ->get();
        */
        return response()->json($checklistt);

    }
}
