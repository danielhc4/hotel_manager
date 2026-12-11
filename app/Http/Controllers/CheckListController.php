<?php

namespace App\Http\Controllers;

use App\Models\Checklist;
use App\Models\ChecklistNotes;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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

        // 3. Unión de ambos resultados
        $checklistt = $checklist_previous_pending
            ->unionAll($checklist_performed)
            ->unionAll($checklist_pending)
            ->get();

        /*
        $checklistt = $checklist
            ->unionAll($checklistPrevious)
            ->get();
        */
        return response()->json($checklistt);

    }
}
