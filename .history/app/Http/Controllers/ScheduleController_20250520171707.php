<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $schedules = Schedule::latest()->paginate(10);
        return view('schedules.index', compact('schedules'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $currentDay = strtolower(Carbon::now()->format('l'));
        return view('schedules.create', compact('currentDay'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            \Log::info('Schedule creation started', [
                'request_data' => $request->all()
            ]);

            // Get the day value and validate day_type
            if (!in_array($request->day_type, ['current', 'specific'])) {
                throw new \Illuminate\Validation\ValidationException(validator([], ['day_type' => 'Day type must be either current or specific']));
            }

            $day = $request->day_type === 'current'
                ? strtolower(\Carbon\Carbon::now()->format('l'))
                : $request->day; // can be comma-separated dates

            // Convert 'on' to true for is_active
            $isActive = $request->has('is_active') && ($request->is_active === 'on' || $request->is_active === true);

            $validated = $request->validate([
                'subject' => 'required|string|max:255',
                'time_in_start' => 'required|date_format:H:i',
                'time_in_end' => 'required|date_format:H:i|after:time_in_start',
                'time_out_start' => 'required|date_format:H:i|after:time_in_end',
                'time_out_end' => 'required|date_format:H:i|after:time_out_start',
            ]);

            // Add the day and is_active to validated data
            $validated['day'] = $day;
            $validated['is_active'] = $isActive;

            // Format times to include seconds
            $validated['time_in_start'] = \Carbon\Carbon::parse($validated['time_in_start'])->format('H:i:s');
            $validated['time_in_end'] = \Carbon\Carbon::parse($validated['time_in_end'])->format('H:i:s');
            $validated['time_out_start'] = \Carbon\Carbon::parse($validated['time_out_start'])->format('H:i:s');
            $validated['time_out_end'] = \Carbon\Carbon::parse($validated['time_out_end'])->format('H:i:s');

            $schedule = Schedule::create($validated);

            return redirect()
                ->route('schedules.index')
                ->with('success', 'Schedule created successfully.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Failed to create schedule. Please try again.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Schedule $schedule)
    {
        return view('schedules.show', compact('schedule'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Schedule $schedule)
    {
        $currentDay = strtolower(Carbon::now()->format('l'));
        return view('schedules.edit', compact('schedule', 'currentDay'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Schedule $schedule)
    {
        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'day' => 'required|string',
            'time_in_start' => 'required',
            'time_in_end' => 'required',
            'time_out_start' => 'required',
            'time_out_end' => 'required',
        ]);

        // Ensure only the time part is saved
        $validated['time_in_start'] = \Carbon\Carbon::parse($request->time_in_start)->format('H:i:s');
        $validated['time_in_end'] = \Carbon\Carbon::parse($request->time_in_end)->format('H:i:s');
        $validated['time_out_start'] = \Carbon\Carbon::parse($request->time_out_start)->format('H:i:s');
        $validated['time_out_end'] = \Carbon\Carbon::parse($request->time_out_end)->format('H:i:s');
        
        // Set is_active based on the checkbox
        $validated['is_active'] = $request->has('is_active');

        $updated = $schedule->update($validated);

        if (!$updated) {
            return back()->withErrors(['error' => 'Failed to update schedule.'])->withInput();
        }

        return redirect()->route('schedules.index')
            ->with('success', 'Schedule updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Schedule $schedule)
    {
        $schedule->delete();

        return redirect()->route('schedules.index')
            ->with('success', 'Schedule deleted successfully.');
    }

    public function toggleStatus(Schedule $schedule)
    {
        $schedule->update(['is_active' => !$schedule->is_active]);

        return redirect()->route('schedules.index')
            ->with('success', 'Schedule status updated successfully.');
    }

    public function bulkStatus(Request $request)
    {
        $request->validate([
            'schedule_ids' => 'required|array',
            'action' => 'required|in:activate,inactivate',
        ]);

        $isActive = $request->action === 'activate' ? 1 : 0;
        Schedule::whereIn('id', $request->schedule_ids)->update(['is_active' => $isActive]);

        return redirect()->route('schedules.index')
            ->with('success', 'Selected schedules have been updated.');
    }

    // Helper to check if a schedule is for today
    private function isScheduleForToday($schedule)
    {
        $today = now()->toDateString();
        $weekday = strtolower(now()->format('l'));
        if (strpos($schedule->day, ',') !== false) {
            // Specific dates
            $dates = explode(',', $schedule->day);
            return in_array($today, $dates);
        } else {
            // Weekday
            return $schedule->day === $weekday;
        }
    }
}
