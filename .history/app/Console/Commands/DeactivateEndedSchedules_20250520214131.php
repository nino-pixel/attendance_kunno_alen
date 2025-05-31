<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Schedule;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class DeactivateEndedSchedules extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'schedules:deactivate-ended';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Deactivate schedules that have ended';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $now = Carbon::now();
        $currentDay = strtolower($now->format('l'));
        $currentTime = $now->format('H:i:s');

        // Get all active schedules for today
        $schedules = Schedule::where('day', $currentDay)
            ->where('is_active', true)
            ->get();

        foreach ($schedules as $schedule) {
            $timeOutEnd = Carbon::parse($schedule->time_out_end)->format('H:i:s');

            // If current time is past the schedule's end time, deactivate it
            if ($currentTime > $timeOutEnd) {
                $schedule->update(['is_active' => false]);
                
                Log::info('Schedule deactivated', [
                    'schedule_id' => $schedule->id,
                    'subject' => $schedule->subject,
                    'day' => $schedule->day,
                    'time_out_end' => $timeOutEnd,
                    'deactivated_at' => $now
                ]);

                $this->info("Schedule {$schedule->subject} has been deactivated.");
            }
        }

        $this->info('Schedule deactivation check completed.');
    }
}
