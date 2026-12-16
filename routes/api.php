<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\BonusesTypeController;
use App\Http\Controllers\CheckListController;
use App\Http\Controllers\ChecklistNotesController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ShiftController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Departments
Route::get('/departments', [DepartmentController::class, 'index']);
Route::get('/departments/{id}', [DepartmentController::class, 'show']);
Route::put('/departments', [DepartmentController::class, 'update']);
Route::post('/departments', [DepartmentController::class, 'store']);
Route::delete('/departments/{department}', [DepartmentController::class, 'destroy']);

// Shifts
Route::get('/shifts', [ShiftController::class, 'index']);
Route::get('/shifts/{id}', [ShiftController::class, 'show']);
Route::put('/shifts', [ShiftController::class, 'update']);
Route::post('/shifts', [ShiftController::class, 'store']);
Route::delete('/shifts/{shift}', [ShiftController::class, 'destroy']);
Route::get('/shift_active', [ShiftController::class, 'activeShifts']);
Route::get('/shift_expired', [ShiftController::class, 'expiredShift']);

// Employees
Route::get('/employees', [EmployeeController::class, 'index']);
Route::get('/employees/{id}', [EmployeeController::class, 'show']);
Route::put('/employees', [EmployeeController::class, 'update']);
Route::post('/employees', [EmployeeController::class, 'store']);
Route::delete('/employees/{employee}', [EmployeeController::class, 'destroy']);

// Activities
Route::get('/activities', [ActivityController::class, 'index']);
Route::get('/activities/{id}', [ActivityController::class, 'show']);
Route::put('/activities', [ActivityController::class, 'update']);
Route::post('/activities', [ActivityController::class, 'store']);
Route::delete('/activities/{activity}', [ActivityController::class, 'destroy']);
Route::get('/activities_grouped', [ActivityController::class, 'activitiesGroupedByShiftsDepts']);

// Checklist
Route::get('/checkList', [CheckListController::class, 'index']);
Route::post('/checkList', [CheckListController::class, 'store']);
Route::get('/checkList_today_notes', [CheckListController::class, 'todayNotes']);
Route::get('/checkList_today', [CheckListController::class, 'getTodayActivities']);
Route::get('/checkList_reminders', [CheckListController::class, 'reminders']);
Route::get('/checkList_expiring', [CheckListController::class, 'expiring']);
Route::get('/checkList/{checklist}/reminder_window', [CheckListController::class, 'reminderWindow']);
Route::put('/checkList/{checklist}/reminder', [CheckListController::class, 'updateReminder']);
Route::get('/checkList_history', [CheckListController::class, 'history']);

// Checklist notes
Route::post('/checkListNotes', [ChecklistNotesController::class, 'store']);
Route::get('/checkListNotes/{checklist}', [ChecklistNotesController::class, 'findByActivity']);

// Attendance
Route::get('/attendance', [AttendanceController::class, 'index']);
Route::get('/attendance_history', [AttendanceController::class, 'history']);
Route::post('/attendance', [AttendanceController::class, 'store']);
Route::put('/attendance', [AttendanceController::class, 'update']);
Route::post('/attendance_upload', [AttendanceController::class, 'upload']);
Route::post('/getAttendanceEmployee', [AttendanceController::class, 'getAttendanceEmployee']);

// Bonuses types
Route::get('/bonuses_types', [BonusesTypeController::class, 'index']);
Route::get('/bonuses_types/{id}', [BonusesTypeController::class, 'show']);
Route::put('/bonuses_types', [BonusesTypeController::class, 'update']);
Route::post('/bonuses_types', [BonusesTypeController::class, 'store']);
Route::delete('/bonuses_types/{bonusesType}', [BonusesTypeController::class, 'destroy']);
