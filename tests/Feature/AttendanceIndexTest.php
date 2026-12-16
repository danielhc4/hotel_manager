<?php

use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $employee = Employee::factory()->create();

    foreach (['2026-12-01 08:00:00', '2026-12-07 08:00:00', '2026-12-13 23:30:00'] as $entry) {
        Attendance::create(['employees_id' => $employee->id, 'real_entry' => $entry]);
    }

    Attendance::create([
        'employees_id' => $employee->id,
        'employee_shift_entry' => '2026-12-10 08:00:00',
        'real_ending' => '2026-12-10 16:00:00',
    ]);
});

test('paginates attendance from newest to oldest', function () {
    $this->getJson('/api/attendance')
        ->assertSuccessful()
        ->assertJsonPath('total', 4)
        ->assertJsonPath('per_page', 15)
        ->assertJsonPath('data.0.real_entry', '2026-12-13 23:30:00')
        ->assertJsonPath('data.1.employee_shift_entry', '2026-12-10 08:00:00');
});

test('filters attendance by an inclusive date range', function () {
    $this->getJson('/api/attendance?date_from=2026-12-07&date_to=2026-12-13')
        ->assertSuccessful()
        ->assertJsonPath('total', 3);
});

test('rejects a date range that ends before it starts', function () {
    $this->getJson('/api/attendance?date_from=2026-12-13&date_to=2026-12-01')
        ->assertUnprocessable()
        ->assertJsonValidationErrors('date_to');
});

test('filters attendance by employee', function () {
    $other = Employee::factory()->create();
    Attendance::create(['employees_id' => $other->id, 'real_entry' => '2026-12-07 08:00:00']);

    $this->getJson("/api/attendance?employees_id={$other->id}")
        ->assertSuccessful()
        ->assertJsonPath('total', 1)
        ->assertJsonPath('data.0.employees_id', $other->id);
});

test('filters attendance by the employee department', function () {
    $other = Employee::factory()->create();
    Attendance::create(['employees_id' => $other->id, 'real_entry' => '2026-12-07 08:00:00']);

    $this->getJson("/api/attendance?departments_id={$other->departments_id}")
        ->assertSuccessful()
        ->assertJsonPath('total', 1)
        ->assertJsonPath('data.0.employee.departments_id', $other->departments_id);
});
