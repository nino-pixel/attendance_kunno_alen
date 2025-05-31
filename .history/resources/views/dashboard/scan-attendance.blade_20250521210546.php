@extends('layouts.app')

@section('content')
<div class="container mt-2">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10 col-12">
            <div class="card shadow-sm mb-2">
                <div class="card-header bg-white" style="background: #fff7f0; margin-bottom: 5px;">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fas fa-qrcode me-2"></i>
                        <h5 class="mb-0" style="font-size: 1rem;">Scan Attendance</h5>
                    </div>
                </div>
                <div class="card-body" style="padding:0;">
                    @if(session('error'))
                        <div class="alert alert-danger text-center" style="font-size:0.95rem; padding: 4px 8px;">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            {{ session('error') }}
                        </div>
                    @endif
                    @if(session('success'))
                        <div class="alert alert-success text-center" style="font-size:0.95rem; padding: 4px 8px;">
                            <i class="fas fa-check-circle me-2"></i>
                            {{ session('success') }}
                        </div>
                    @endif
                    @if(session('time_in'))
                        <div class="alert alert-info text-center" style="font-size:0.95rem; padding: 4px 8px;">
                            <i class="fas fa-clock me-2"></i>
                            <strong>Time In Recorded!</strong><br>
                            Student: {{ session('student_name') }}<br>
                            Time: {{ session('time') }}<br>
                            Status: {{ session('status') }}
                        </div>
                    @endif
                    @if(session('time_out'))
                        <div class="alert alert-warning text-center" style="font-size:0.95rem; padding: 4px 8px;">
                            <i class="fas fa-clock me-2"></i>
                            <strong>Time Out Recorded!</strong><br>
                            Student: {{ session('student_name') }}<br>
                            Time: {{ session('time') }}
                        </div>
                    @endif

                    @if($activeSchedules->count() > 0)
                            @php
                                $now = \Carbon\Carbon::now();
                            @endphp

                        <!-- Active Schedules Header -->
                        <div style="border-top: 1px solid #eee; border-bottom: 1px solid #eee; padding: 12px 16px; margin-bottom: 5px;">
                            <div class="d-flex align-items-center gap-2">
                                <i class="fas fa-clock"></i>
                                <h5 class="mb-0" style="font-size: 1rem;">Active Schedules</h5>
                                                </div>
                                            </div>

                        <!-- Active Schedules Content -->
                        <div class="p-2">
                            <div style="display: flex; justify-content: center; flex-wrap: wrap; gap: 16px;">
                                    @foreach($activeSchedules as $schedule)
                                        @php
                                            $timeInStart = \Carbon\Carbon::parse($schedule->time_in_start);
                                            $timeInEnd = \Carbon\Carbon::parse($schedule->time_in_end);
                                            $timeOutStart = \Carbon\Carbon::parse($schedule->time_out_start);
                                            $timeOutEnd = \Carbon\Carbon::parse($schedule->time_out_end);
                                            $window = '';
                                            if ($now->between($timeInStart, $timeInEnd)) {
                                                $window = 'Time In Window';
                                            } elseif ($now->between($timeOutStart, $timeOutEnd)) {
                                                $window = 'Time Out Window';
                                            } else {
                                                $window = 'Out of Window';
                                            }
                                        @endphp
                                    <div class="card p-1 m-0" style="width: 280px; font-size:0.95rem; box-shadow:0 1px 2px #0001;">
                                            <div class="card-body p-2 text-center">
                                                <div class="badge bg-info text-dark mb-1" style="font-size:0.80rem;">{{ $window }}</div>
                                                <div class="fw-bold mb-1" style="font-size:1.05rem;">{{ $schedule->subject }}</div>
                                                <div class="mb-1" style="font-size:0.95rem;"><i class="fas fa-sign-in-alt me-1"></i>{{ Carbon\Carbon::parse($schedule->time_in_start)->format('H:i') }} - {{ Carbon\Carbon::parse($schedule->time_in_end)->format('H:i') }}</div>
                                                <div class="mb-1" style="font-size:0.95rem;"><i class="fas fa-sign-out-alt me-1"></i>{{ Carbon\Carbon::parse($schedule->time_out_start)->format('H:i') }} - {{ Carbon\Carbon::parse($schedule->time_out_end)->format('H:i') }}</div>
                                                <div class="form-check d-flex justify-content-center mt-2">
                                                    <input class="form-check-input schedule-selector" type="radio" name="schedule_id" value="{{ $schedule->id }}" @if($loop->first) checked @endif>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                        </div>

                        <hr class="my-4" style="border-top: 2px solid #fbbf24; border-radius: 2px; max-width: 400px; margin-left: auto; margin-right: auto; opacity: 1;">

                        <!-- Scan QR Code Header (Left-Aligned) -->
                        <div style="border-top: 1px solid #eee; border-bottom: 1px solid #eee; padding: 12px 16px; margin-bottom: 5px; margin-top: 5px;">
                            <div class="d-flex align-items-center gap-2">
                                        <i class="fas fa-qrcode me-2"></i>
                                <h5 class="mb-0" style="font-size: 1rem;">Scan QR Code</h5>
                            </div>
                                </div>

                        <!-- QR Scanner and Manual Input -->
                        <div class="p-2">
                            <div style="border: 1px solid #eee; border-radius: 12px; box-shadow: 0 1px 4px #0001; max-width: 480px; margin: 0 auto 16px auto; padding: 16px; background: #fff;">
                                <div id="qr-reader" style="width: 100%; min-width: 300px; max-width: 440px; margin: 0 auto;"></div>
                                    <div id="camera-error" class="alert alert-danger mt-2" style="display:none; font-size: 0.9rem;"></div>
                                    <div class="mt-2">
                                        <label for="qr-image-upload" class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-upload me-2"></i>Upload QR Image
                                        </label>
                                        <input type="file" id="qr-image-upload" accept="image/*" style="display:none;">
                                    </div>
                                    <div id="upload-error" class="alert alert-danger mt-2" style="display:none; font-size: 0.9rem;"></div>
                            </div>

                            <div class="card w-100 mb-2">
                                <div class="card-body text-center p-3">
                                    <form id="attendance-form" method="POST" action="{{ route('attendance.scanInput') }}" style="display: flex; gap: 10px; justify-content: center;">
                                        @csrf
                                        <div style="flex: 1; max-width: 800px;">
                                            <input type="text" name="student_id" class="form-control form-control-lg text-center" placeholder="Enter Student ID" required autofocus style="font-size: 1.1rem; height: 48px;">
                                        </div>
                                        <button type="submit" class="btn btn-primary d-flex justify-content-center align-items-center px-4" style="font-weight: bold; height: 48px; white-space: nowrap;">
                                            <i class="fas fa-paper-plane me-2"></i>Submit
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="alert alert-warning text-center" style="font-size: 0.95rem;">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            No active schedules at this time.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@if($activeSchedules->count() > 0)
<script src="{{ asset('js/html5-qrcode.min.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const html5QrcodeScanner = new Html5QrcodeScanner("qr-reader", {
        fps: 10,
        qrbox: { width: 500, height: 500 },
        rememberLastUsedCamera: true,
        showTorchButtonIfSupported: true,
        aspectRatio: 1.33,
        formatsToSupport: [ Html5QrcodeSupportedFormats.QR_CODE ],
        videoConstraints: {
            width: { min: 1280, ideal: 1920, max: 1920 },
            height: { min: 720, ideal: 1080, max: 1080 }
        }
    });

    function onScanSuccess(decodedText, decodedResult) {
        document.querySelector('input[name="student_id"]').value = decodedText;
        document.getElementById('attendance-form').submit();
    }

    function onScanError(errorMessage) {
        console.error(`QR Code scan error: ${errorMessage}`);
    }

    html5QrcodeScanner.render(onScanSuccess, onScanError);

    const qrImageInput = document.getElementById('qr-image-upload');
    const uploadError = document.getElementById('upload-error');
    if (qrImageInput) {
        qrImageInput.addEventListener('change', function(e) {
            uploadError.style.display = 'none';
            if (e.target.files && e.target.files[0]) {
                const file = e.target.files[0];
                const reader = new FileReader();
                reader.onload = function(ev) {
                    const img = new Image();
                    img.onload = function() {
                        const qr = new Html5Qrcode("qr-reader-temp");
                        qr.scanFile(file, true)
                            .then(decodedText => {
                                document.querySelector('input[name="student_id"]').value = decodedText;
                                document.getElementById('attendance-form').submit();
                            })
                            .catch(err => {
                                uploadError.textContent = 'No QR code found in the uploaded image.';
                                uploadError.style.display = 'block';
                            });
                    };
                    img.src = ev.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
    }
});
</script>
@endif
@endsection 
