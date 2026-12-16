<?php

use App\Models\Department;
use App\Models\Employee;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('lists departments with their employee count', function () {
    $department = Department::factory()->create();
    Employee::factory()->count(2)->create(['departments_id' => $department->id]);

    $this->getJson('/api/departments')
        ->assertSuccessful()
        ->assertJsonPath('0.employees_count', 2);
});

test('deletes a department without employees', function () {
    $department = Department::factory()->create();

    $this->deleteJson("/api/departments/{$department->id}")->assertNoContent();

    expect(Department::find($department->id))->toBeNull();
});

test('does not delete a department with employees', function () {
    $department = Department::factory()->create();
    Employee::factory()->create(['departments_id' => $department->id]);

    $this->deleteJson("/api/departments/{$department->id}")
        ->assertUnprocessable()
        ->assertJsonPath('message', 'El departamento tiene 1 empleado(s) asignado(s) y no se puede eliminar.');

    expect(Department::find($department->id))->not->toBeNull();
});
