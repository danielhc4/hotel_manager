<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index(Request $request)
    {
        $departments = Department::withCount('employees')->get();
        if ($request->wantsJson()) {
            return response()->json($departments);
        }

        return view('departments');
    }

    public function show(Request $request, int $id)
    {
        $department = Department::find($id);

        if ($request->wantsJson()) {
            if (! $department) {
                return response()->json(['message' => 'Departamento no encontrado'], 404);
            }

            return response()->json($department);
        }

        return $department;
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'int'],
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'description' => ['required', 'string', 'min:3'],
        ]);
        $department = Department::find($validated['id']);
        $department->update($validated);

        return response()->json($department->loadCount('employees'), 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:3|max:100',
            'description' => 'required|string|min:3',
        ]);
        $department = Department::create($validated);

        return response()->json($department->loadCount('employees'), 200);
    }

    /**
     * Un departamento con empleados no se puede eliminar: la llave foránea de employees lo impide.
     */
    public function destroy(Department $department)
    {
        $employeesCount = $department->employees()->count();

        if ($employeesCount > 0) {
            return response()->json([
                'message' => "El departamento tiene {$employeesCount} empleado(s) asignado(s) y no se puede eliminar.",
            ], 422);
        }

        $department->delete();

        return response()->noContent();
    }
}
