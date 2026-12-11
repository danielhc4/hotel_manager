<?php

namespace App\Models;

use Database\Factories\EmployeeFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class Employee extends Model
{
    /** @use HasFactory<EmployeeFactory> */
    use HasFactory, Notifiable;

    protected $table = 'employees';
    protected $primaryKey = 'id';
    public $timestamps = true;
    protected $fillable = [
        'first_name',
        'middle_name',
        'paternal_surename',
        'maternal_surename',
        'company_employee_id',
        'departments_id',
        'phone',
        'address',
        'state',
        'salary',
        'monday_entry',    'monday_ending',
        'tuesday_entry',   'tuesday_ending',
        'wednesday_entry', 'wednesday_ending',
        'thursday_entry',  'thursday_ending',
        'friday_entry',    'friday_ending',
        'saturday_entry',  'saturday_ending',
        'sunday_entry',    'sunday_ending',
    ];

    protected $casts = [
        'salary' => 'decimal:2',
    ];

    public function department() {
        return $this->belongsTo(Department::class, 'departments_id');
    }
}