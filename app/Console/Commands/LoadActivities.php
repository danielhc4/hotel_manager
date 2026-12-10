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
        $current_time = Carbon::createFromFormat('H:i:s', date('H:i:s'));
        $current_datetime = Carbon::now();
        $bimestral_start_months = [1,3,5,7,9,11];

        $activities = Activity::all();
        foreach($activities as $activity) {

            switch ($activity->frecuency) {
                case 'daily':
                    $this->registerActivityByTime($activity);
                break;
                case 'weekly':
                    $start_week = now()->startOfWeek(Carbon::MONDAY)->toIso8601String();
                    $end_week = now()->endOfWeek(Carbon::SUNDAY)->toIso8601String();
                    $last_checklisted_activity = Checklist::where('created_at', '>=', $start_week)
                    ->where('created_at', '<=', $end_week)
                    ->where('activities_id', '=', $activity->id)->get();
                    if($last_checklisted_activity->count() == 0) {
                        if($activity->weekdays === null) {
                            $this->registerActivityByTime($activity);
                        }
                        else {
                            $days = json_decode($activity->weekdays);
                            foreach($days as $day) {
                                if($day === $current_datetime->dayOfWeekIso) {
                                    $this->registerActivityByTime($activity);
                                }
                            }
                        }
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
                    $next_month = null;
                    $previuos_month = null;
                    $last_checklisted_activity = null;
                    if(in_array(Carbon::now()->month, $bimestral_start_months)) {
                        $next_month = Carbon::now()->addMonthNoOverflow();
                    }
                    else {
                        $previuos_month = Carbon::now()->subMonthNoOverflow();
                    }
                    if($activity->start_month == null || in_array($activity->start_month, $bimestral_start_months)) {
                        if($next_month !== null) {
                            $last_checklisted_activity = Checklist::where('created_at', '>=', $current_datetime->startOfMonth())
                            ->where('created_at', '<=', $next_month->endOfMonth())
                            ->where('activities_id', '=', $activity->id)->get();
                        }
                        if($previuos_month !== null) {
                            $last_checklisted_activity = Checklist::where('created_at', '>=', $previuos_month->startOfMonth())
                            ->where('created_at', '<=', $current_datetime->endOfMonth())
                            ->where('activities_id', '=', $activity->id)->get();
                        }
                        if($last_checklisted_activity->count() == 0) {
                            $register_activity_to_checklist = new Checklist();
                            $register_activity_to_checklist->activities_id = $activity->id;
                            if($activity->employees_id !== null) {
                                $register_activity_to_checklist->employees_id = $activity->employees_id;
                            }
                            $register_activity_to_checklist->save();
                        }
                    }
                    else {
                        if((Carbon::now()->month % $activity->start_month) == 0) {
                            $start_bimonth = Carbon::now()->startOfMonth();
                            $end_bimonth = $start_bimonth->copy()->addMonthNoOverflow()->endOfMonth();
                            $last_checklisted_activity = Checklist::where('created_at', '>=', $start_bimonth)
                            ->where('created_at', '<=', $end_bimonth)
                            ->where('activities_id', '=', $activity->id)->get();
                            if($last_checklisted_activity->count() == 0) {
                                $register_activity_to_checklist = new Checklist();
                                $register_activity_to_checklist->activities_id = $activity->id;
                                if($activity->employees_id !== null) {
                                    $register_activity_to_checklist->employees_id = $activity->employees_id;
                                }
                                $register_activity_to_checklist->save();
                            }
                        }
                        else {
                            $end_bimonth = Carbon::now()->endOfMonth();
                            $start_bimonth = $end_bimonth->copy()->subMonthNoOverflow();
                            $last_checklisted_activity = Checklist::where('created_at', '>=', $start_bimonth)
                            ->where('created_at', '<=', $end_bimonth)
                            ->where('activities_id', '=', $activity->id)->get();
                            if($last_checklisted_activity->count() == 0) {
                                $register_activity_to_checklist = new Checklist();
                                $register_activity_to_checklist->activities_id = $activity->id;
                                if($activity->employees_id !== null) {
                                    $register_activity_to_checklist->employees_id = $activity->employees_id;
                                }
                                $register_activity_to_checklist->save();
                            }
                        }
                    }
                break;
                case 'semiannual':
                    if($activity->start_month == null) {
                        $start_semiannual = Carbon::create(now()->year, 1, 1)->startOfMonth();
                        $end_semiannual = Carbon::create(now()->year, 6, 1)->endOfMonth();
                        if(Carbon::now()->month >= 7 && Carbon::now()->month <= 12) {
                            $start_semiannual = Carbon::create(now()->year, 7, 1)->startOfMonth();
                            $end_semiannual = Carbon::create(now()->year, 12, 1)->endOfMonth();
                        }
                        $last_checklisted_activity_datetime = Checklist::where('created_at', '>=', $start_semiannual)
                        ->where('created_at', '<=', $end_semiannual)
                        ->where('activities_id', '=', $activity->id)->get();
                        if($last_checklisted_activity_datetime->count() == 0) {
                            $register_activity_to_checklist = new Checklist();
                            $register_activity_to_checklist->activities_id = $activity->id;
                            if($activity->employees_id !== null) {
                                $register_activity_to_checklist->employees_id = $activity->employees_id;
                            }
                            $register_activity_to_checklist->save();
                        }

                    }
                    else {

                        $start_semiannual = Carbon::create(now()->year, $activity->start_month, 1)->startOfMonth();
                        $end_semiannual = $start_semiannual->copy()->addMonths(5)->endOfMonth();

                        if(Carbon::now()->month >= $start_semiannual->month && Carbon::now()->month <= $end_semiannual->month) {
                            $last_checklisted_activity_datetime = Checklist::where('created_at', '>=', $start_semiannual)
                            ->where('created_at', '<=', $end_semiannual)
                            ->where('activities_id', '=', $activity->id)->get();

                            if($last_checklisted_activity_datetime->count() == 0) {
                                $register_activity_to_checklist = new Checklist();
                                $register_activity_to_checklist->activities_id = $activity->id;
                                if($activity->employees_id !== null) {
                                    $register_activity_to_checklist->employees_id = $activity->employees_id;
                                }
                                $register_activity_to_checklist->save();
                            }
                        }
                        else {
                            $start_semiannual->addMonths(6);
                            $end_semiannual->addMonths(6);
                            $last_checklisted_activity_datetime = Checklist::where('created_at', '>=', $start_semiannual)
                            ->where('created_at', '<=', $end_semiannual)
                            ->where('activities_id', '=', $activity->id)->get();
                            if($last_checklisted_activity_datetime->count() == 0) {
                                $register_activity_to_checklist = new Checklist();
                                $register_activity_to_checklist->activities_id = $activity->id;
                                if($activity->employees_id !== null) {
                                    $register_activity_to_checklist->employees_id = $activity->employees_id;
                                }
                                $register_activity_to_checklist->save();
                            }
                        }
                    }
                break;

                default:
                    // code...
                break;
            }

        }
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
                $activity_time = Carbon::createFromFormat('H:i:s', $activity->shift->entry);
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
