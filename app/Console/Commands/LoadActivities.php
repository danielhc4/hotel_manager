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
        $bimestral_start_months = [1,3,5,7,9,11, 12];

        $activities = Activity::all();
        foreach($activities as $activity) {

            switch ($activity->frecuency) {
                case 'daily':
                    $this->registerActivityByTime($activity);
                break;
                case 'weekly':
                    if($current_datetime->dayOfWeekIso == env('HM_START_OF_WEEK', 1)) {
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
                    else {
                        if($activity->weekdays !== null) {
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
                    $last_checklisted_activity = Checklist::where('activities_id', $activity->id)->latest()->first();
                    if($last_checklisted_activity !== null) {
                        $last_checklisted_activity_datetime = Carbon::createFromFormat('Y-m-d H:i:s', $last_checklisted_activity->created_at);
                        if(!$current_datetime->isSameMonth($last_checklisted_activity_datetime)) {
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
                break;
                case 'bimonthly':
                    if($activity->start_month == null) {
                        if(in_array($current_datetime->month, $bimestral_start_months)) {
                            $start_date = Carbon::create($current_datetime->year, $current_datetime->month, 1)->startOfMonth();
                            $end_date = $start_date->copy()->addMonthNoOverflow()->endOfMonth();
                            $last_checklisted_activity_datetime = Checklist::where('created_at', '>=', $start_date)
                            ->where('created_at', '<=', $end_date)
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
                    else {
                        $start_date = Carbon::create($current_datetime->year, $activity->start_month, 1)->startOfMonth();
                        $end_date = $start_date->copy()->addMonthNoOverflow()->endOfMonth();
                        $last_checklisted_activity_datetime = Checklist::where('created_at', '>=', $start_date)
                        ->where('created_at', '<=', $end_date)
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
                break;
                case 'semiannual':
                    if($activity->start_month == null) {
                        if($current_datetime->month == 1 || $current_datetime->month == 6) {
                            $start_date = Carbon::create($current_datetime->year, $current_datetime->month, 1)->startOfMonth();
                            $end_date = $start_date->copy()->addMonths(6)->endOfMonth();
                            $last_checklisted_activity_datetime = Checklist::where('created_at', '>=', $start_date)
                            ->where('created_at', '<=', $end_date)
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
                    else {
                        $start_date = Carbon::create($current_datetime->year, $current_datetime->month, 1)->startOfMonth();
                        $end_date = $start_date->copy()->addMonths(6)->endOfMonth();
                        $last_checklisted_activity_datetime = Checklist::where('created_at', '>=', $start_date)
                        ->where('created_at', '<=', $end_date)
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
                break;
                
                default:
                    // code...
                break;
            }

        }
    }


    private function registerActivityByTime(Activity $activity) {
        $current_time = Carbon::createFromFormat('H:i:s', date('H:i:s'));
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
                $activity_time = Carbon::createFromFormat('H:i:s', $activity->start_time);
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
