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
        @if(request('date'))
            <p>Date: {{ \Carbon\Carbon::parse(request('date'))->format('F d, Y') }}</p>
        @endif
        @if(request('schedule_id'))
            <p>Schedule: {{ $records->first()->schedule->subject }}</p>
        @endif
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
                <th>Student ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Course</th>
                <th>Year & Section</th>
                @if(!request('time_type') || request('time_type') === 'time_in')
                    <th>Time In</th>
                @endif
                @if(!request('time_type') || request('time_type') === 'time_out')
                    <th>Time Out</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse($records as $record)
                <tr>
                    <td>{{ $record->date->format('M d, Y') }}</td>
                    <td>{{ $record->student->student_id }}</td>
                    <td>{{ $record->student->first_name }}</td>
                    <td>{{ $record->student->last_name }}</td>
                    <td>{{ $record->student->course }}</td>
                    <td>{{ $record->student->year }} - {{ $record->student->section }}</td>
                    @if(!request('time_type') || request('time_type') === 'time_in')
                        <td>{{ $record->time_in ? \Carbon\Carbon::parse($record->time_in)->format('h:i A') : '-' }}</td>
                    @endif
                    @if(!request('time_type') || request('time_type') === 'time_out')
                        <td>{{ $record->time_out ? \Carbon\Carbon::parse($record->time_out)->format('h:i A') : '-' }}</td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="{{ !request('time_type') ? '8' : '7' }}" style="text-align: center;">No attendance records found</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>This is a computer-generated document. No signature is required.</p>
    </div>
</body>
</html> 