<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Student;
use App\Models\Schedule;
use App\Models\Attendance;
use Carbon\Carbon;

class PruneSoftDeletes extends Command
{
    protected $signature = 'prune:soft-deletes {--days=30}';
    protected $description = 'Permanently delete soft-deleted records older than specified days';

    public function handle()
    {
        $days = $this->option('days');
        $date = Carbon::now()->subDays($days);

        // Permanently delete soft-deleted students
        $deletedStudents = Student::onlyTrashed()
            ->where('deleted_at', '<', $date)
            ->forceDelete();
        $this->info("Permanently deleted {$deletedStudents} soft-deleted students");

        // Permanently delete soft-deleted schedules
        $deletedSchedules = Schedule::onlyTrashed()
            ->where('deleted_at', '<', $date)
            ->forceDelete();
        $this->info("Permanently deleted {$deletedSchedules} soft-deleted schedules");

        // Permanently delete soft-deleted attendance records
        $deletedAttendance = Attendance::onlyTrashed()
            ->where('deleted_at', '<', $date)
            ->forceDelete();
        $this->info("Permanently deleted {$deletedAttendance} soft-deleted attendance records");
    }
} 