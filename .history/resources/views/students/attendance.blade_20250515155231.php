@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Attendance Records for {{ $student->name }}</h1>
    <form action="{{ route('students.attendance', $student) }}" method="GET" class="mb-4">
        <div class="form-group">
            <label for="date">Filter by Date:</label>
            <input type="date" name="date" id="date" class="form-control" value="{{ request('date') }}">
        </div>
        <button type="submit" class="btn btn-primary">Filter</button>
    </form>
    <table class="table">
        <thead>
            <tr>
                <th>Date</th>
                <th>Time In</th>
                <th>Time Out</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($attendanceRecords as $record)
            <tr>
                <td>{{ $record->date }}</td>
                <td>{{ $record->time_in }}</td>
                <td>{{ $record->time_out }}</td>
                <td>{{ $record->status }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection 