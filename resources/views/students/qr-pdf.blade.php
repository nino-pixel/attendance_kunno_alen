<!DOCTYPE html>
<html>
<head>
    <title>QR Code for {{ $student->name }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            padding: 15px;
        }
        .qr-container {
            margin: 15px auto;
            padding: 15px;
            background: white;
            border-radius: 6px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            display: inline-block;
        }
        .qr-code {
            margin: 8px 0;
        }
        .student-info {
            margin-top: 15px;
            font-size: 12px;
            color: #666;
        }
        .student-name {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 8px;
            color: #333;
        }
        .student-id {
            font-size: 14px;
            color: #666;
            margin-bottom: 5px;
        }
        .qr-code img {
            width: 180px;
            height: 180px;
            object-fit: contain;
        }
        @page {
            margin: 10px;
            size: A4;
        }
    </style>
</head>
<body>
    <div class="qr-container">
        <div class="student-name">{{ $student->name }}</div>
        <div class="student-id">{{ $student->student_id }}</div>
        <div class="qr-code">
            <img src="data:image/svg+xml;base64,{{ base64_encode($student->qr_code) }}" alt="QR Code">
        </div>
        <div class="student-info">
            Scan this QR code for attendance
        </div>
    </div>
</body>
</html> 