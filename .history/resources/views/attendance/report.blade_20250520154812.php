<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Attendance Record</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: bold;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            color: #666;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Attendance Record</h1>
        <p>Date Generated: {{ now()->format('F d, Y h:i A') }}</p>
        @if(request('time_type'))
            <p>Type: {{ ucfirst(str_replace('_', ' ', request('time_type'))) }}</p>
        @else
            <p>Type: Both Time In and Time Out</p>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Schedule</th>
                <th>Student ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Course</th>
                <th>Year & Section</th>
                <th>Time In</th>
                <th>Time Out</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($records as $record)
                <tr>
                    <td>{{ $record->date->format('M d, Y') }}</td>
                    <td>{{ $record->schedule->subject }}</td>
                    <td>{{ $record->student->student_id }}</td>
                    <td>{{ $record->student->first_name }}</td>
                    <td>{{ $record->student->last_name }}</td>
                    <td>{{ $record->student->course }}</td>
                    <td>{{ $record->student->year }} - {{ $record->student->section }}</td>
                    <td>{{ $record->time_in ? \Carbon\Carbon::parse($record->time_in)->format('h:i A') : '-' }}</td>
                    <td>{{ $record->time_out ? \Carbon\Carbon::parse($record->time_out)->format('h:i A') : '-' }}</td>
                    <td>{{ $record->status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" style="text-align: center;">No attendance records found</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>This is a computer-generated document. No signature is required.</p>
    </div>
</body>
</html> 