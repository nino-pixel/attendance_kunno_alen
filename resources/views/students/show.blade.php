@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Student Details</h5>
            <div>
                <a href="{{ route('students.edit', $student) }}" class="btn btn-primary">Edit</a>
                <a href="{{ route('students.download-qr', $student) }}" class="btn btn-success">Download QR Code</a>
                <form action="{{ route('students.destroy', $student) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this student?')">Delete</button>
                </form>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <p><strong>Student ID:</strong> {{ $student->student_id }}</p>
                <p><strong>Name:</strong> {{ $student->name }}</p>
                <p><strong>Email:</strong> {{ $student->email }}</p>
            </div>
            <div class="col-md-6 text-center">
                <h5>QR Code</h5>
                <div class="qr-code-container">
                    {!! $student->qr_code !!}
                </div>
                <p class="mt-2"><small>Scan this QR code for attendance</small></p>
            </div>
        </div>

        <h5 class="mt-4">Attendance Records</h5>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Schedule</th>
                        <th>Status</th>
                        <th>Time In</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($student->attendances as $attendance)
                        <tr>
                            <td>{{ $attendance->date }}</td>
                            <td>{{ $attendance->schedule->subject }}</td>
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

<style>
    .qr-code-container {
        display: inline-block;
        padding: 20px;
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .qr-code-container svg {
        max-width: 200px;
        height: auto;
    }
</style>
@endsection 