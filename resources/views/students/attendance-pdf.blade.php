<!DOCTYPE html>
<html>
<head>
    <title>Attendance Records for {{ $student->name }}</title>
    <style>
        body { font-family: Arial, sans-serif; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h1>Attendance Records for {{ $student->name }}</h1>
    <table>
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
</body>
</html> 