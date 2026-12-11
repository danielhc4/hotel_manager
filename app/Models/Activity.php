<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Database\Factories\ActivityFactory;
use Illuminate\Notifications\Notifiable;

class Activity extends Model
{
    /** @use HasFactory<ActivityFactory> */
    use HasFactory, Notifiable;

    protected $table = 'activities';
    protected $primaryKey = 'id';
    public $timestamps = true;
    protected $fillable = [
		'name',
        'description',
        'frecuency',
        'weekdays',
        'start_time',
        'start_month',
        'is_active',
        'employees_id',
		'shifts_id'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function shift() {
        return $this->belongsTo(Shift::class, 'shifts_id', 'id');
    }

    public function employee() {
        return $this->belongsTo(Employee::class, 'employees_id', 'id');
    }

}
