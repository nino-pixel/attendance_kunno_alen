@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Schedule Details</h5>
            <div>
                <a href="{{ route('schedules.edit', $schedule) }}" class="btn btn-primary">Edit</a>
                <form action="{{ route('schedules.destroy', $schedule) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this schedule?')">Delete</button>
                </form>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <p><strong>Subject:</strong> {{ $schedule->subject }}</p>
                <p><strong>Day:</strong> {{ $schedule->day }}</p>
                <p><strong>Start Time:</strong> {{ $schedule->start_time }}</p>
                <p><strong>End Time:</strong> {{ $schedule->end_time }}</p>
                <p><strong>Time In:</strong> {{ $schedule->time_in_start }} - {{ $schedule->time_in_end }}</p>
                <p><strong>Time Out:</strong> {{ $schedule->time_out_start }} - {{ $schedule->time_out_end }}</p>
            </div>
        </div>

        <h5 class="mt-4">Attendance Records</h5>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Student</th>
                        <th>Status</th>
                        <th>Time In</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($schedule->attendances as $attendance)
                        <tr>
                            <td>{{ $attendance->date }}</td>
                            <td>{{ $attendance->student->name }}</td>
                            <td>{{ $attendance->status }}</td>
                            <td>{{ $attendance->time_in }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">No attendance records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection 