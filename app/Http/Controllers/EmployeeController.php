<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        if ($request->wantsJson()) {
            if ($request->input('campo') !== null && $request->input('q') !== null) {
                $validated = $request->validate([
                    'campo' => ['required', 'in:departments_id,first_name,middle_name,paternal_surename,maternal_surename,phone'],
                    'q' => ['required', 'string'],
                ]);
                $employees = Employee::with([
                    'department',
                ])->where($validated['campo'], '=', $validated['q'])->get();

                return response()->json($employees);
            } else {
                $employees = Employee::with([
                    'department',
                ])->get();

                return response()->json($employees);
            }
        }

        return view('employees');

    }

    public function show(Request $request, int $id)
    {
        $employee = Employee::with([
            'department',
        ])->find($id);

        if ($request->wantsJson()) {
            if (! $employee) {
                return response()->json(['message' => 'Empleado no encontrado'], 404);
            }

            return response()->json($employee);
        }

        // No view assigned
        return $employee;
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'int'],
            'first_name' => ['required', 'string', 'max:256'],
            'middle_name' => ['nullable', 'string', 'max:256'],
            'paternal_surename' => ['required', 'string', 'max:256'],
            'maternal_surename' => ['required', 'string', 'max:256'],
            'company_employee_id' => ['nullable', 'string', 'max:20'],
            'departments_id' => ['required', 'integer', 'exists:departments,id'],
            'phone' => ['required', 'string', 'digits:10'],
            'address' => ['nullable', 'string', 'max:256'],
            'state' => ['required', Rule::in(['ACTIVE', 'ON_VACATIONS', 'ABSENT'])],
            'salary' => ['nullable', 'numeric', 'min:0', 'max:99999999.99', 'decimal:0,2'],
            ...$this->scheduleRules(),
        ]);
        $employee = Employee::find($validated['id']);
        $employee->update($validated);
        $employee2 = Employee::with([
            'department',
        ])->findOrFail($validated['id']);

        return response()->json($employee2, 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:256'],
            'middle_name' => ['nullable', 'string', 'max:256'],
            'paternal_surename' => ['required', 'string', 'max:256'],
            'maternal_surename' => ['required', 'string', 'max:256'],
            'company_employee_id' => ['nullable', 'string', 'max:20'],
            'departments_id' => ['required', 'integer', 'exists:departments,id'],
            'phone' => ['required', 'string', 'digits:10'],
            'address' => ['nullable', 'string', 'max:256'],
            'state' => ['required', Rule::in(['ACTIVE', 'ON_VACATIONS', 'ABSENT'])],
            'salary' => ['nullable', 'numeric', 'min:0', 'max:99999999.99', 'decimal:0,2'],
            ...$this->scheduleRules(),
        ]);
        $employee = Employee::create($validated);

        return response()->json($employee, 200);
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();

        return response()->noContent();
    }

    /**
     * Reglas de validación para el horario semanal (<dia>_entry / <dia>_ending).
     * Acepta HH:MM (input type="time") y HH:MM:SS (lo que devuelve MySQL).
     * Entrada y salida en NULL indican día de descanso; si se captura una, se requiere la otra.
     * Si el campo no se envía, la BD aplica su default (NULL, descanso).
     */
    private function scheduleRules(): array
    {
        $rules = [];
        foreach (['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'] as $day) {
            $rules["{$day}_entry"] = ['sometimes', 'nullable', 'date_format:H:i,H:i:s', "required_with:{$day}_ending"];
            $rules["{$day}_ending"] = ['sometimes', 'nullable', 'date_format:H:i,H:i:s', "required_with:{$day}_entry"];
        }

        return $rules;
    }
}
