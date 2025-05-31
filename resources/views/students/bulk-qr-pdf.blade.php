<!DOCTYPE html>
<html>
<head>
    <title>Student QR Codes</title>
    <style>
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            height: 100%;
        }
        .qr-grid {
            display: table;
            width: 100%;
            border-spacing: 0;
            margin: 0;
            padding: 0;
            vertical-align: top;
        }
        .qr-row {
            display: table-row;
        }
        .qr-item {
            display: table-cell;
            text-align: center;
            vertical-align: top;
            padding: 0;
            margin: 0;
            padding-top: 30px; /* Add top margin for each cell */
        }
        .qr-code {
            width: 200px;
            height: 200px;
            margin: 0 auto;
        }
        .qr-code img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        .student-name {
            font-size: 14px;
            font-weight: bold;
            margin-top: 10px;
            margin-bottom: 2px;
            color: #333;
        }
        .student-id {
            font-size: 12px;
            color: #666;
            margin-bottom: 2px;
        }
        .scan-message {
            font-size: 11px;
            color: #666;
            margin-top: 4px;
        }
        @page {
            margin: 25px 10px 10px 10px;
            size: A4;
        }
    </style>
</head>
<body>
    <div class="qr-grid">
        @foreach($students->chunk(3) as $row)
            <div class="qr-row">
                @foreach($row as $student)
                    <div class="qr-item">
                        <div class="qr-code">
                            <img src="data:image/svg+xml;base64,{{ base64_encode($student->qr_code) }}" alt="QR Code">
                        </div>
                        <div class="student-name">{{ $student->name }}</div>
                        <div class="student-id">ID: {{ $student->student_id }}</div>
                        <div class="scan-message">Scan QR code for attendance</div>
                    </div>
                @endforeach
                @for($i = $row->count(); $i < 3; $i++)
                    <div class="qr-item"></div>
                @endfor
            </div>
        @endforeach
    </div>
</body>
</html> 