<?php

namespace App\Http\Controllers;

use App\Models\AttendanceRecord;
use App\Models\Schedule;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        
        // Get today's statistics
        $todayStats = [
            'total' => Student::count(),
            'time_in' => AttendanceRecord::whereDate('date', $today)
                ->whereNotNull('time_in')
                ->count(),
            'time_out' => AttendanceRecord::whereDate('date', $today)
                ->whereNotNull('time_out')
                ->count(),
            'active_schedule' => false,
            'current_schedule' => null
        ];

        // Check for active schedule
        $currentSchedule = Schedule::where('day', strtolower($today->format('l')))
            ->where('is_active', true)
            ->first();

        if ($currentSchedule) {
            $now = Carbon::now();
            $timeInStart = Carbon::parse($currentSchedule->time_in_start);
            $timeInEnd = Carbon::parse($currentSchedule->time_in_end);
            $timeOutStart = Carbon::parse($currentSchedule->time_out_start);
            $timeOutEnd = Carbon::parse($currentSchedule->time_out_end);

            if ($now->between($timeInStart, $timeInEnd) || $now->between($timeOutStart, $timeOutEnd)) {
                $todayStats['active_schedule'] = true;
                $todayStats['current_schedule'] = $currentSchedule->subject;
            }
        }

        // Get all active schedules for today
        $dayOfWeek = strtolower($today->format('l'));
        $activeSchedules = Schedule::where('day', $dayOfWeek)
            ->where('is_active', true)
            ->get();

        // If there is at least one active schedule for today, set active_schedule to true
        if ($activeSchedules->count() > 0) {
            $todayStats['active_schedule'] = true;
            $todayStats['current_schedule'] = $activeSchedules->first()->subject;
        }

        $charts = [];
        
        // Get the earliest time in and latest time out from all active schedules
        $earliestTimeIn = null;
        $latestTimeOut = null;
        
        foreach ($activeSchedules as $schedule) {
            $timeInStart = Carbon::parse($schedule->time_in_start);
            $timeOutEnd = Carbon::parse($schedule->time_out_end);
            
            if ($earliestTimeIn === null || $timeInStart->lt($earliestTimeIn)) {
                $earliestTimeIn = $timeInStart;
            }
            
            if ($latestTimeOut === null || $timeOutEnd->gt($latestTimeOut)) {
                $latestTimeOut = $timeOutEnd;
            }
        }

        // If no schedules found, use default times
        if ($earliestTimeIn === null || $latestTimeOut === null) {
            $earliestTimeIn = Carbon::createFromTime(6, 30);
            $latestTimeOut = Carbon::createFromTime(20, 30);
        }

        // Create time slots
        $slots = [];
        $slotLabels = [];
        $current = $earliestTimeIn->copy();
        
        while ($current <= $latestTimeOut) {
            $slots[] = [
                'start' => $current->copy(),
                'end' => $current->copy()->addHour()->subMinute(),
            ];
            $slotLabels[] = $current->format('g:i A');
            $current->addHour();
        }

        foreach ($activeSchedules as $schedule) {
            // Get schedule specific time range
            $scheduleStartTime = Carbon::parse($schedule->time_in_start);
            $scheduleEndTime = Carbon::parse($schedule->time_out_end);
            
            // Create time slots for this specific schedule
            $slots = [];
            $slotLabels = [];
            $current = $scheduleStartTime->copy();
            
            while ($current <= $scheduleEndTime) {
                $slots[] = [
                    'start' => $current->copy(),
                    'end' => $current->copy()->addHour()->subMinute(),
                ];
                $slotLabels[] = $current->format('g:i A');
                $current->addHour();
            }

            $records = AttendanceRecord::whereDate('date', $today)
                ->where('schedule_id', $schedule->id)
                ->get();
                
            $slotData = collect($slots)->map(function($slot) use ($records) {
                $timeInCount = $records->filter(function($rec) use ($slot) {
                    if (!$rec->time_in) return false;
                    $time = Carbon::parse($rec->time_in);
                    return $time->between($slot['start'], $slot['end']);
                })->count();
                $timeOutCount = $records->filter(function($rec) use ($slot) {
                    if (!$rec->time_out) return false;
                    $time = Carbon::parse($rec->time_out);
                    return $time->between($slot['start'], $slot['end']);
                })->count();
                return [
                    'label' => $slot['start']->format('g:i A'),
                    'time_in_count' => $timeInCount,
                    'time_out_count' => $timeOutCount
                ];
            })->values();
            
            $charts[] = [
                'schedule' => $schedule,
                'slotLabels' => $slotLabels,
                'slotData' => $slotData
            ];
        }

        // Calculate daily summary (all schedules)
        $allRecords = AttendanceRecord::whereDate('date', $today)->get();
        $dailySummary = [
            'total_time_in' => $allRecords->whereNotNull('time_in')->count(),
            'total_time_out' => $allRecords->whereNotNull('time_out')->count(),
            'average_attendance' => ($allRecords->count() > 0 && $activeSchedules->count() > 0) 
                ? $allRecords->whereNotNull('time_in')->count() / $activeSchedules->count() 
                : 0,
            'attendance_rate' => $todayStats['total'] > 0 
                ? round(($allRecords->whereNotNull('time_in')->count() / $todayStats['total']) * 100, 1)
                : 0
        ];

        // Get recent attendance records
        $recentAttendance = AttendanceRecord::with(['student', 'schedule' => function($query) {
            $query->withTrashed();
        }])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return view('dashboard.index', compact(
            'todayStats',
            'recentAttendance',
            'charts',
            'dailySummary',
            'activeSchedules'
        ));
    }
} 