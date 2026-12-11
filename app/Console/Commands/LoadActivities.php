<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Carbon\Carbon;

use App\Models\Activity;
use App\Models\Checklist;
use Illuminate\Support\Facades\Log;


#[Signature('app:load-activities')]
#[Description('Load activities into checklist')]
class LoadActivities extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $current_datetime = Carbon::now();

        $activities = Activity::where('is_active', true)->get();
        foreach($activities as $activity) {

            switch ($activity->frecuency) {
                case 'daily':
                    $this->registerActivityByTime($activity);
                break;
                case 'weekly':
                    if($activity->weekdays === null) {
                        // Sin días específicos: una vez por semana (lunes a domingo)
                        $start_week = now()->startOfWeek(Carbon::MONDAY);
                        $end_week = now()->endOfWeek(Carbon::SUNDAY);
                        $is_listed_this_week = Checklist::where('created_at', '>=', $start_week)
                        ->where('created_at', '<=', $end_week)
                        ->where('activities_id', '=', $activity->id)->exists();
                        if(!$is_listed_this_week) {
                            $this->registerActivityByTime($activity);
                        }
                    }
                    elseif(in_array($current_datetime->dayOfWeekIso, $this->weekdaysOf($activity), true)) {
                        // Con días específicos: una vez en cada día marcado;
                        // registerActivityByTime evita repetirla el mismo día
                        $this->registerActivityByTime($activity);
                    }
                break;
                case 'monthly':
                    $start_month = now()->startOfMonth();
                    $end_month = now()->endOfMonth();
                    $last_checklisted_activity = Checklist::where('created_at', '>=', $start_month)
                    ->where('created_at', '<=', $end_month)
                    ->where('activities_id', '=', $activity->id)->get();
                    if($last_checklisted_activity->count() == 0) {
                        $register_activity_to_checklist = new Checklist();
                        $register_activity_to_checklist->activities_id = $activity->id;
                        if($activity->employees_id !== null) {
                            $register_activity_to_checklist->employees_id = $activity->employees_id;
                        }
                        $register_activity_to_checklist->save();
                    }
                break;

                case 'bimonthly':
                    // Bimestres a partir de start_month (sin start_month: ene-feb, mar-abr, ...)
                    [$start_bimonth, $end_bimonth] = $this->currentPeriodRange((int) ($activity->start_month ?? 1), 2);
                    $this->registerActivityIfNotListedBetween($activity, $start_bimonth, $end_bimonth);
                break;

                case 'semiannual':
                    // Semestres a partir de start_month (sin start_month: ene-jun y jul-dic)
                    [$start_semiannual, $end_semiannual] = $this->currentPeriodRange((int) ($activity->start_month ?? 1), 6);
                    $this->registerActivityIfNotListedBetween($activity, $start_semiannual, $end_semiannual);
                break;

                default:
                    // code...
                break;
            }

        }
    }


    /**
     * Periodo de $periodMonths meses que contiene la fecha actual, para periodos que inician
     * en $startMonth (y luego cada $periodMonths meses). Puede abarcar dos años,
     * por ejemplo dic-ene en bimestres u oct-mar en semestres.
     *
     * @return array{0: Carbon, 1: Carbon} Inicio y fin del periodo
     */
    private function currentPeriodRange(int $startMonth, int $periodMonths, ?Carbon $now = null): array
    {
        $now = ($now ?? Carbon::now())->copy();
        $monthsSincePeriodStart = ($now->month - $startMonth + 12) % $periodMonths;

        $start = $now->startOfMonth()->subMonthsNoOverflow($monthsSincePeriodStart);
        $end = $start->copy()->addMonthsNoOverflow($periodMonths - 1)->endOfMonth();

        return [$start, $end];
    }

    /**
     * Días de la semana (ISO: 1 = lunes … 7 = domingo) en que toca la actividad.
     * Acepta números o texto ("1") y descarta valores inválidos.
     *
     * @return array<int, int>
     */
    private function weekdaysOf(Activity $activity): array
    {
        $days = is_array($activity->weekdays) ? $activity->weekdays : json_decode((string) $activity->weekdays, true);

        if (! is_array($days)) {
            return [];
        }

        return array_values(array_filter(
            array_map('intval', $days),
            fn (int $day): bool => $day >= 1 && $day <= 7
        ));
    }

    /**
     * Registra la actividad en la checklist si no tiene ningún registro entre $start y $end.
     */
    private function registerActivityIfNotListedBetween(Activity $activity, Carbon $start, Carbon $end): void
    {
        $is_listed = Checklist::where('created_at', '>=', $start)
            ->where('created_at', '<=', $end)
            ->where('activities_id', '=', $activity->id)
            ->exists();

        if ($is_listed) {
            return;
        }

        $register_activity_to_checklist = new Checklist();
        $register_activity_to_checklist->activities_id = $activity->id;
        if ($activity->employees_id !== null) {
            $register_activity_to_checklist->employees_id = $activity->employees_id;
        }
        $register_activity_to_checklist->save();
    }

    private function registerActivityByTime(Activity $activity) {
        $current_time = Carbon::createFromFormat('!H:i:s', date('H:i:s'));
        $current_datetime = Carbon::now();
        $activity_listed = false;
        $last_checklisted_activity = Checklist::where('activities_id', $activity->id)->latest()->first();


        if($last_checklisted_activity !== null) {
            $last_checklisted_activity_datetime = Carbon::createFromFormat('Y-m-d H:i:s', $last_checklisted_activity->created_at);
            if($current_datetime->isSameDay($last_checklisted_activity_datetime)) {
                $activity_listed = true;
            }
        }

        if(!$activity_listed) {
            if($activity->start_time !== null) {
                $activity_time = Carbon::createFromFormat('!H:i:s', $activity->start_time);
                if($current_time->gte($activity_time)) {
                    $register_activity_to_checklist = new Checklist();
                    $register_activity_to_checklist->activities_id = $activity->id;
                    if($activity->employees_id !== null) {
                        $register_activity_to_checklist->employees_id = $activity->employees_id;
                    }
                    $register_activity_to_checklist->save();
                }
            }
            elseif($activity->shifts_id !== null) {
                $activity_time = Carbon::createFromFormat('!H:i:s', $activity->shift->entry);
                if($current_time->gte($activity_time)) {
                    $register_activity_to_checklist = new Checklist();
                    $register_activity_to_checklist->activities_id = $activity->id;
                    if($activity->employees_id !== null) {
                        $register_activity_to_checklist->employees_id = $activity->employees_id;
                    }
                    $register_activity_to_checklist->save();
                }
            }
            else {
                $register_activity_to_checklist = new Checklist();
                $register_activity_to_checklist->activities_id = $activity->id;
                if($activity->employees_id !== null) {
                    $register_activity_to_checklist->employees_id = $activity->employees_id;
                }
                $register_activity_to_checklist->save();
            }
        }
    }

}
