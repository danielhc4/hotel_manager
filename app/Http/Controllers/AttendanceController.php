<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        if ($request->wantsJson()) {
            $attendance = Attendance::with([
                'employee.department',
            ])->orderByDesc('entry')->get();

            return response()->json($attendance);
        }

        return view('attandance');
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'int'],
            'employees_id' => ['required', 'integer'],
            'entry' => ['required', 'date_format:Y-m-d H:i:s'],
            'ending' => ['required', 'date_format:Y-m-d H:i:s'],
        ]);
        $department = Attendance::find($validated['id']);
        $department->update($validated);

        return response()->json($department, 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employees_id' => ['required', 'integer'],
            'entry' => ['required', 'date_format:Y-m-d H:i:s'],
            'ending' => ['required', 'date_format:Y-m-d H:i:s'],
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
            ->where('attendance.entry', '<=', now())
            ->select(
                'attendance.id AS attendance_id',
                'attendance.entry AS attendance_entry',
                'attendance.ending AS attendance_ending',
                'employees.id AS employees_id',
                'employees.first_name AS employees_first_name',
                'employees.middle_name AS employees_middle_name',
                'employees.paternal_surename AS employees_paternal_surename',
                'employees.maternal_surename AS employees_maternal_surename',
            )
            ->orderBy('attendance.entry', 'DESC')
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
            ->whereBetween('entry', [$start, $end])
            ->get();
    }
}
