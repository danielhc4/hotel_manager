<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Database\Factories\ActivityFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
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
        'shifts_id',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function shift()
    {
        return $this->belongsTo(Shift::class, 'shifts_id', 'id');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employees_id', 'id');
    }

    /**
     * Periodo de la frecuencia de la actividad que contiene $now: día, semana (lunes a domingo), mes,
     * o bimestre, trimestre, semestre y año contados a partir de start_month (sin start_month, desde enero).
     *
     * @return array{0: CarbonImmutable, 1: CarbonImmutable}|null Inicio y fin del periodo, o null si la frecuencia no se reconoce
     */
    public function currentPeriod(?CarbonImmutable $now = null): ?array
    {
        $now ??= CarbonImmutable::now();

        $periodMonths = [
            'bimonthly' => 2,
            'quarterly' => 3,
            'semiannual' => 6,
            'annual' => 12,
        ];

        if (isset($periodMonths[$this->frecuency])) {
            $months = $periodMonths[$this->frecuency];
            $monthsSincePeriodStart = ($now->month - (int) ($this->start_month ?? 1) + 12) % $months;
            $start = $now->startOfMonth()->subMonthsNoOverflow($monthsSincePeriodStart);

            return [$start, $start->addMonthsNoOverflow($months - 1)->endOfMonth()];
        }

        return match ($this->frecuency) {
            'daily' => [$now->startOfDay(), $now->endOfDay()],
            'weekly' => [$now->startOfWeek(CarbonImmutable::MONDAY), $now->endOfWeek(CarbonImmutable::SUNDAY)],
            'monthly' => [$now->startOfMonth(), $now->endOfMonth()],
            default => null,
        };
    }
}
