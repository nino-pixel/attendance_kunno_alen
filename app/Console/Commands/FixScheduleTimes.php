<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Schedule;
use Carbon\Carbon;

class FixScheduleTimes extends Command
{
    protected $signature = 'schedules:fix-times';
    protected $description = 'Fix schedule times to ensure proper format and order';

    public function handle()
    {
        $schedules = Schedule::all();
        $fixed = 0;

        foreach ($schedules as $schedule) {
            try {
                // Convert times to Carbon objects
                $timeInStart = Carbon::createFromFormat('H:i:s', $schedule->time_in_start);
                $timeInEnd = Carbon::createFromFormat('H:i:s', $schedule->time_in_end);
                $timeOutStart = Carbon::createFromFormat('H:i:s', $schedule->time_out_start);
                $timeOutEnd = Carbon::createFromFormat('H:i:s', $schedule->time_out_end);

                // Ensure proper order
                if ($timeInEnd->lt($timeInStart)) {
                    $timeInEnd->addDay();
                }
                if ($timeOutStart->lt($timeInEnd)) {
                    $timeOutStart->addDay();
                }
                if ($timeOutEnd->lt($timeOutStart)) {
                    $timeOutEnd->addDay();
                }

                // Update schedule
                $schedule->update([
                    'time_in_start' => $timeInStart->format('H:i:s'),
                    'time_in_end' => $timeInEnd->format('H:i:s'),
                    'time_out_start' => $timeOutStart->format('H:i:s'),
                    'time_out_end' => $timeOutEnd->format('H:i:s'),
                ]);

                $fixed++;
            } catch (\Exception $e) {
                $this->error("Failed to fix schedule ID {$schedule->id}: {$e->getMessage()}");
            }
        }

        $this->info("Fixed {$fixed} schedules.");
    }
} 