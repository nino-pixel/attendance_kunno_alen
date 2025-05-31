<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use App\Traits\VerifiesUserIdentity;

class ScheduleController extends Controller
{
    use VerifiesUserIdentity;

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
            Log::info('Schedule creation started', [
                'request_data' => $request->all()
            ]);

            // Get the day value and validate day_type
            if (!in_array($request->day_type, ['current', 'specific'])) {
                throw new \Illuminate\Validation\ValidationException(validator([], ['day_type' => 'Day type must be either current or specific']));
            }

            // List of valid days
            $validDays = ['monday','tuesday','wednesday','thursday','friday','saturday','sunday'];

            $day = $request->day_type === 'current' ? strtolower(Carbon::now()->format('l')) : strtolower($request->day);

            // Validate that the day is a valid day name
            if (!in_array($day, $validDays)) {
                throw new \Illuminate\Validation\ValidationException(validator([], ['day' => 'Day must be a valid day of the week']));
            }

            Log::info('Day value determined', [
                'day_type' => $request->day_type,
                'day' => $day
            ]);

            // Convert 'on' to true for is_active
            $isActive = $request->has('is_active') && ($request->is_active === 'on' || $request->is_active === true);

        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'time_in_start' => 'required|date_format:H:i',
            'time_in_end' => 'required|date_format:H:i|after:time_in_start',
            'time_out_start' => 'required|date_format:H:i|after:time_in_end',
            'time_out_end' => 'required|date_format:H:i|after:time_out_start',
            ]);

            Log::info('Validation passed', [
                'validated_data' => $validated
        ]);

            // Add the day and is_active to validated data
            $validated['day'] = $day;
            $validated['is_active'] = $isActive;

            Log::info('Processing time formats', [
                'original_times' => [
                    'time_in_start' => $validated['time_in_start'],
                    'time_in_end' => $validated['time_in_end'],
                    'time_out_start' => $validated['time_out_start'],
                    'time_out_end' => $validated['time_out_end'],
                ]
            ]);

            // Format times to include seconds
            $validated['time_in_start'] = Carbon::parse($validated['time_in_start'])->format('H:i:s');
            $validated['time_in_end'] = Carbon::parse($validated['time_in_end'])->format('H:i:s');
            $validated['time_out_start'] = Carbon::parse($validated['time_out_start'])->format('H:i:s');
            $validated['time_out_end'] = Carbon::parse($validated['time_out_end'])->format('H:i:s');

            Log::info('Time formats processed', [
                'processed_times' => [
                    'time_in_start' => $validated['time_in_start'],
                    'time_in_end' => $validated['time_in_end'],
                    'time_out_start' => $validated['time_out_start'],
                    'time_out_end' => $validated['time_out_end'],
                ]
            ]);

            // Create the schedule
            Log::info('Attempting to create schedule with data', [
                'final_data' => $validated
            ]);

        $schedule = Schedule::create($validated);

            Log::info('Schedule created successfully', [
                'schedule_id' => $schedule->id,
                'schedule_data' => $schedule->toArray()
            ]);

            return redirect()
                ->route('schedules.index')
            ->with('success', 'Schedule created successfully.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation failed during schedule creation', [
                'validation_errors' => $e->errors(),
                'request_data' => $request->all()
            ]);
            throw $e;
        } catch (\Exception $e) {
            Log::error('Failed to create schedule', [
                'error' => $e->getMessage(),
                'error_class' => get_class($e),
                'stack_trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);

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

    public function getData(Schedule $schedule)
    {
        return response()->json([
            'subject' => $schedule->subject,
            'day' => $schedule->day,
            'time_in_start' => $schedule->time_in_start,
            'time_in_end' => $schedule->time_in_end,
            'time_out_start' => $schedule->time_out_start,
            'time_out_end' => $schedule->time_out_end,
            'is_active' => $schedule->is_active,
        ]);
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
        if (request()->wantsJson()) {
            $verification = $this->verifyUserIdentity(request());
            if ($verification->getStatusCode() === 200) {
                $schedule->delete();
                return response()->json(['success' => true]);
            }
            return $verification;
        }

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

    public function bulkDelete(Request $request)
    {
        if (request()->wantsJson()) {
            return $this->verifyUserIdentity(request());
        }

        $request->validate([
            'schedule_ids' => 'required|array',
        ]);

        $scheduleIds = json_decode($request->schedule_ids, true);
        
        if (empty($scheduleIds)) {
            return redirect()->route('schedules.index')
                ->with('error', 'No schedules selected for deletion.');
        }

        Schedule::whereIn('id', $scheduleIds)->delete();

        return redirect()->route('schedules.index')
            ->with('success', 'Selected schedules have been permanently deleted.');
    }
}
