<?php

namespace App\Http\Controllers;

use App\Models\AttendanceRecord;
use App\Models\Student;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\AttendanceExport;
use Maatwebsite\Excel\Facades\Excel;

class AttendanceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = AttendanceRecord::with(['student', 'schedule' => function($query) {
            $query->withTrashed();
        }])
            ->when($request->date, function($q) use ($request) {
                return $q->whereDate('date', $request->date);
            })
            ->when($request->schedule_id, function($q) use ($request) {
                return $q->where('schedule_id', $request->schedule_id);
            })
            ->when($request->course, function($q) use ($request) {
                return $q->whereHas('student', function($query) use ($request) {
                    $query->where('course', $request->course);
                });
            })
            ->when($request->year, function($q) use ($request) {
                return $q->whereHas('student', function($query) use ($request) {
                    $query->where('year', $request->year);
                });
            })
            ->when($request->section, function($q) use ($request) {
                return $q->whereHas('student', function($query) use ($request) {
                    $query->where('section', $request->section);
                });
            })
            ->when($request->time_type, function($q) use ($request) {
                switch($request->time_type) {
                    case 'time_in':
                        return $q->whereNotNull('time_in');
                    case 'time_out':
                        return $q->whereNotNull('time_out');
                    case 'both':
                        return $q->whereNotNull('time_in')->whereNotNull('time_out');
                    default:
                        return $q;
                }
            })
            ->when($request->search, function($q) use ($request) {
                return $q->whereHas('student', function($query) use ($request) {
                    $query->where('student_id', 'like', '%' . $request->search . '%')
                          ->orWhere('first_name', 'like', '%' . $request->search . '%')
                          ->orWhere('last_name', 'like', '%' . $request->search . '%');
                });
            })
            ->orderBy('date', 'desc')
            ->orderBy('time_in', 'desc');

        $records = $query->paginate(10);
        $schedules = Schedule::withTrashed()->orderBy('subject')->get();
        $courses = Student::distinct()->pluck('course')->sort();

        return view('attendance.index', compact('records', 'schedules', 'courses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $students = Student::all();
        $schedules = Schedule::where('is_active', true)->get();
        return view('attendance.create', compact('students', 'schedules'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'schedule_id' => 'required|exists:schedules,id',
            'date' => 'required|date',
            'time_in' => 'required',
            'time_out' => 'nullable',
            'status' => 'required|in:present,late,absent',
        ]);

        $schedule = Schedule::findOrFail($validated['schedule_id']);
        $timeIn = Carbon::parse($validated['time_in']);
        $scheduleTimeIn = Carbon::parse($schedule->time_in);

        if ($timeIn->gt($scheduleTimeIn)) {
            $validated['status'] = 'late';
        }

        AttendanceRecord::create($validated);

        return redirect()->route('attendance.index')
            ->with('success', 'Attendance record created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(AttendanceRecord $attendance)
    {
        return view('attendance.show', compact('attendance'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AttendanceRecord $attendance)
    {
        $students = Student::all();
        $schedules = Schedule::where('is_active', true)->get();
        return view('attendance.edit', compact('attendance', 'students', 'schedules'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AttendanceRecord $attendance)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'schedule_id' => 'required|exists:schedules,id',
            'date' => 'required|date',
            'time_in' => 'required',
            'time_out' => 'nullable',
            'status' => 'required|in:present,late,absent',
        ]);

        $schedule = Schedule::findOrFail($validated['schedule_id']);
        $timeIn = Carbon::parse($validated['time_in']);
        $scheduleTimeIn = Carbon::parse($schedule->time_in);

        if ($timeIn->gt($scheduleTimeIn)) {
            $validated['status'] = 'late';
        }

        $attendance->update($validated);

        return redirect()->route('attendance.index')
            ->with('success', 'Attendance record updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AttendanceRecord $attendance)
    {
        $attendance->delete();

        return redirect()->route('attendance.index')
            ->with('success', 'Attendance record deleted successfully.');
    }

    public function downloadReport(Request $request)
    {
        $query = AttendanceRecord::with(['student', 'schedule']);

        // Apply filters
        if ($request->filled('date')) {
            $query->whereDate('date', $request->date);
        }
        if ($request->filled('schedule_id')) {
            $query->where('schedule_id', $request->schedule_id);
        }
        if ($request->filled('course')) {
            $query->whereHas('student', function($q) use ($request) {
                $q->where('course', $request->course);
            });
        }
        if ($request->filled('year')) {
            $query->whereHas('student', function($q) use ($request) {
                $q->where('year', $request->year);
            });
        }
        if ($request->filled('section')) {
            $query->whereHas('student', function($q) use ($request) {
                $q->where('section', $request->section);
            });
        }
        if ($request->filled('time_type')) {
            switch($request->time_type) {
                case 'time_in':
                    $query->whereNotNull('time_in');
                    break;
                case 'time_out':
                    $query->whereNotNull('time_out');
                    break;
                case 'both':
                    $query->whereNotNull('time_in')->whereNotNull('time_out');
                    break;
            }
        }
        if ($request->filled('search')) {
            $query->whereHas('student', function($q) use ($request) {
                $q->where('student_id', 'like', '%' . $request->search . '%')
                  ->orWhere('first_name', 'like', '%' . $request->search . '%')
                  ->orWhere('last_name', 'like', '%' . $request->search . '%');
            });
        }

        $records = $query->orderBy('date', 'desc')
                        ->orderBy('time_in', 'desc')
                        ->get();

        $pdf = PDF::loadView('attendance.report', compact('records'));
        
        return $pdf->download('attendance-record-' . now()->format('Y-m-d') . '.pdf');
    }

    public function downloadExcel(Request $request)
    {
        $query = AttendanceRecord::with(['student', 'schedule']);

        // Apply filters
        if ($request->filled('date')) {
            $query->whereDate('date', $request->date);
        }
        if ($request->filled('schedule_id')) {
            $query->where('schedule_id', $request->schedule_id);
        }
        if ($request->filled('course')) {
            $query->whereHas('student', function($q) use ($request) {
                $q->where('course', $request->course);
            });
        }
        if ($request->filled('year')) {
            $query->whereHas('student', function($q) use ($request) {
                $q->where('year', $request->year);
            });
        }
        if ($request->filled('section')) {
            $query->whereHas('student', function($q) use ($request) {
                $q->where('section', $request->section);
            });
        }
        if ($request->filled('time_type')) {
            switch($request->time_type) {
                case 'time_in':
                    $query->whereNotNull('time_in');
                    break;
                case 'time_out':
                    $query->whereNotNull('time_out');
                    break;
                case 'both':
                    $query->whereNotNull('time_in')->whereNotNull('time_out');
                    break;
            }
        }
        if ($request->filled('search')) {
            $query->whereHas('student', function($q) use ($request) {
                $q->where('student_id', 'like', '%' . $request->search . '%')
                  ->orWhere('first_name', 'like', '%' . $request->search . '%')
                  ->orWhere('last_name', 'like', '%' . $request->search . '%');
            });
        }

        $records = $query->orderBy('date', 'desc')
                        ->orderBy('time_in', 'desc')
                        ->get();

        return Excel::download(new AttendanceExport($records, $request->time_type), 'attendance-record-' . now()->format('Y-m-d') . '.xlsx');
    }

    public function scanQR(Request $request)
    {
        $student = Student::where('student_id', $request->student_id)->firstOrFail();
        $schedule = Schedule::where('is_active', true)->firstOrFail();
        $now = \Carbon::now();
        $today = $now->toDateString();

        // Check for existing attendance for this student, schedule, and date
        $existingAttendance = AttendanceRecord::where('student_id', $student->id)
            ->where('schedule_id', $schedule->id)
            ->where('date', $today)
            ->first();

        if ($existingAttendance && $existingAttendance->time_in) {
            return response()->json([
                'success' => false,
                'message' => 'Student has already timed in for ' . $schedule->subject,
                'student_id' => $student->student_id,
                'name' => $student->first_name . ' ' . $student->last_name
            ]);
        }

        $status = $now->gt(\Carbon::parse($schedule->time_in)) ? 'late' : 'present';

        if (!$existingAttendance) {
            AttendanceRecord::create([
                'student_id' => $student->id,
                'schedule_id' => $schedule->id,
                'date' => $today,
                'time_in' => $now->toTimeString(),
                'status' => $status,
            ]);
        } else {
            $existingAttendance->time_in = $now->toTimeString();
            $existingAttendance->status = $status;
            $existingAttendance->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'Time in recorded successfully for ' . $schedule->subject,
            'student_id' => $student->student_id,
            'name' => $student->first_name . ' ' . $student->last_name
        ]);
    }

    public function scanInputPage()
    {
        $now = now();
        $dayOfWeek = strtolower($now->format('l'));
        $currentTime = $now->format('H:i:s');

        // Get all active schedules for today
        $activeSchedules = Schedule::where('day', $dayOfWeek)
            ->where('is_active', true)
            ->get()
            ->filter(function($schedule) use ($currentTime) {
                $timeInStart = Carbon::parse($schedule->time_in_start)->format('H:i:s');
                $timeInEnd = Carbon::parse($schedule->time_in_end)->format('H:i:s');
                $timeOutStart = Carbon::parse($schedule->time_out_start)->format('H:i:s');
                $timeOutEnd = Carbon::parse($schedule->time_out_end)->format('H:i:s');

                return ($currentTime >= $timeInStart && $currentTime <= $timeInEnd) ||
                       ($currentTime >= $timeOutStart && $currentTime <= $timeOutEnd);
            });

        \Log::info('Active schedules for scanning', [
            'count' => $activeSchedules->count(),
            'schedules' => $activeSchedules->toArray()
        ]);

        return view('dashboard.scan-attendance', [
            'activeSchedules' => $activeSchedules,
            'currentSchedule' => $activeSchedules->first()
        ]);
    }

    public function scanInput(Request $request)
    {
        $schedule = null;
        
        if ($request->has('schedule_id')) {
            $schedule = Schedule::findOrFail($request->schedule_id);
        } else {
            $schedule = $this->getCurrentSchedule();
        }
        
        if (!$schedule) {
            return redirect()->back()->with('error', 'No active schedule at this time.');
        }

        $student = Student::where('student_id', $request->student_id)->first();
        
        if (!$student) {
            return redirect()->back()->with('error', 'Student not found.');
        }

        $now = now();
        $today = $now->toDateString();
        
        // Check if we're in the time-in or time-out window
        $isTimeInWindow = $now->between(
            Carbon::parse($schedule->time_in_start),
            Carbon::parse($schedule->time_in_end)
        );
        
        $isTimeOutWindow = $now->between(
            Carbon::parse($schedule->time_out_start),
            Carbon::parse($schedule->time_out_end)
        );

        // Check if attendance already recorded for today's specific schedule
        $existingAttendance = AttendanceRecord::where('student_id', $student->id)
            ->where('schedule_id', $schedule->id)
            ->whereDate('date', $today)
            ->first();

        if ($isTimeInWindow) {
            if ($existingAttendance && $existingAttendance->time_in) {
                return redirect()->back()->with('error', 'Student has already timed in for ' . $schedule->subject);
            }

            $status = $now->gt(Carbon::parse($schedule->time_in_start)) ? 'late' : 'present';

            if (!$existingAttendance) {
                $attendance = new AttendanceRecord();
                $attendance->student_id = $student->id;
                $attendance->schedule_id = $schedule->id;
                $attendance->date = $today;
                $attendance->time_in = $now->format('H:i:s');
                $attendance->status = $status;
                $attendance->save();
            } else {
                $existingAttendance->time_in = $now->format('H:i:s');
                $existingAttendance->status = $status;
                $existingAttendance->save();
            }

            return redirect()->back()
                ->with('success', 'Time in recorded successfully for ' . $schedule->subject)
                ->with('student_name', $student->first_name . ' ' . $student->last_name)
                ->with('time', $now->format('H:i:s'))
                ->with('status', $status)
                ->with('time_in', true);
        }

        if ($isTimeOutWindow) {
            if (!$existingAttendance) {
                // Allow time out even if no time in: create a new record with time_out only
                $attendance = new AttendanceRecord();
                $attendance->student_id = $student->id;
                $attendance->schedule_id = $schedule->id;
                $attendance->date = $today;
                $attendance->time_in = null;
                $attendance->time_out = $now->format('H:i:s');
                $attendance->status = 'absent';
                $attendance->save();

                return redirect()->back()
                    ->with('success', 'Time out recorded successfully for ' . $schedule->subject)
                    ->with('student_name', $student->first_name . ' ' . $student->last_name)
                    ->with('time', $now->format('H:i:s'))
                    ->with('time_out', true);
            }

            if ($existingAttendance->time_out) {
                return redirect()->back()->with('error', 'Student has already timed out for ' . $schedule->subject);
            }

            $existingAttendance->time_out = $now->format('H:i:s');
            $existingAttendance->save();

            return redirect()->back()
                ->with('success', 'Time out recorded successfully for ' . $schedule->subject)
                ->with('student_name', $student->first_name . ' ' . $student->last_name)
                ->with('time', $now->format('H:i:s'))
                ->with('time_out', true);
        }

        return redirect()->back()->with('error', 'Not within the allowed time window for ' . $schedule->subject);
    }

    private function getCurrentSchedule()
    {
        $now = now();
        $dayOfWeek = strtolower($now->format('l'));
        $currentTime = $now->format('H:i:s');

        \Log::info('Checking current schedule', [
            'dayOfWeek' => $dayOfWeek,
            'currentTime' => $currentTime,
            'date' => $now->toDateString()
        ]);

        // First, get all active schedules for today
        $schedules = Schedule::where('day', $dayOfWeek)
            ->where('is_active', true)
            ->get();

        \Log::info('Found schedules for today', [
            'count' => $schedules->count(),
            'schedules' => $schedules->toArray()
        ]);

        // Then check each schedule's time windows
        foreach ($schedules as $schedule) {
            $timeInStart = Carbon::parse($schedule->time_in_start)->format('H:i:s');
            $timeInEnd = Carbon::parse($schedule->time_in_end)->format('H:i:s');
            $timeOutStart = Carbon::parse($schedule->time_out_start)->format('H:i:s');
            $timeOutEnd = Carbon::parse($schedule->time_out_end)->format('H:i:s');

            \Log::info('Checking schedule time windows', [
                'schedule_id' => $schedule->id,
                'subject' => $schedule->subject,
                'current_time' => $currentTime,
                'time_in_window' => "$timeInStart - $timeInEnd",
                'time_out_window' => "$timeOutStart - $timeOutEnd"
            ]);

            // Check if current time falls within either time window
            if (($currentTime >= $timeInStart && $currentTime <= $timeInEnd) ||
                ($currentTime >= $timeOutStart && $currentTime <= $timeOutEnd)) {
                
                \Log::info('Found matching schedule', [
                    'schedule_id' => $schedule->id,
                    'subject' => $schedule->subject,
                    'day' => $schedule->day,
                    'time_in_start' => $timeInStart,
                    'time_in_end' => $timeInEnd,
                    'time_out_start' => $timeOutStart,
                    'time_out_end' => $timeOutEnd,
                    'current_time' => $currentTime
                ]);

                return $schedule;
            }
        }

        \Log::info('No matching schedule found', [
            'day' => $dayOfWeek,
            'time' => $currentTime
        ]);

        return null;
    }
}
