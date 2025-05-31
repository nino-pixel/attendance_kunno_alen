@extends('layouts.app')

@section('content')
<div class="container mt-2">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10 col-12">
            <div class="card shadow-sm mb-2">
                <div class="card-header bg-white py-2 px-3 d-flex align-items-center justify-content-between" style="background: #fff7f0;">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fas fa-qrcode me-2"></i>
                        <h5 class="mb-0" style="font-size: 1rem;">Scan Attendance</h5>
                    </div>
                </div>
                <div class="card-body p-2">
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
                        @php $count = $activeSchedules->count(); @endphp
                        <!-- Schedules with radio buttons moved higher and made wider, with time window label -->
                        <div class="mb-2 mt-1">
                            @php
                                $now = \Carbon\Carbon::now();
                            @endphp
                            @if($count === 1)
                                <div style="display: flex; justify-content: center; align-items: flex-start; min-height: 120px; width: 100%; gap: 16px;">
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
                                        <div class="card p-1 m-0" style="min-width:220px; max-width:320px; font-size:0.95rem; box-shadow:0 1px 2px #0001;">
                                            <div class="card-body p-2 text-center">
                                                <div class="badge bg-info text-dark mb-1" style="font-size:0.80rem;">{{ $window }}</div>
                                                <div class="fw-bold mb-1" style="font-size:1.05rem;">{{ $schedule->subject }}</div>
                                                <div class="mb-1" style="font-size:0.95rem;"><i class="fas fa-sign-in-alt me-1"></i>{{ Carbon\Carbon::parse($schedule->time_in_start)->format('H:i') }} - {{ Carbon\Carbon::parse($schedule->time_in_end)->format('H:i') }}</div>
                                                <div class="mb-1" style="font-size:0.95rem;"><i class="fas fa-sign-out-alt me-1"></i>{{ Carbon\Carbon::parse($schedule->time_out_start)->format('H:i') }} - {{ Carbon\Carbon::parse($schedule->time_out_end)->format('H:i') }}</div>
                                                <div class="form-check d-flex justify-content-center mt-2">
                                                    <input class="form-check-input schedule-selector" type="radio" name="schedule_id" value="{{ $schedule->id }}" checked>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @elseif($count === 2)
                                <div style="display: flex; justify-content: center; align-items: flex-start; gap: 24px; width: 100%;">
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
                                        <div class="card p-1 m-0" style="min-width:220px; max-width:320px; font-size:0.95rem; box-shadow:0 1px 2px #0001;">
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
                            @elseif($count > 2)
                                <div class="row justify-content-center">
                                    @foreach($activeSchedules as $i => $schedule)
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
                                        <div class="col-12 col-sm-6 col-md-4 d-flex justify-content-center mb-2">
                                            <div class="card p-1 m-0 w-100" style="min-width:220px; max-width:320px; font-size:0.95rem; box-shadow:0 1px 2px #0001;">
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
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        <hr class="my-4" style="border-top: 2px solid #fbbf24; border-radius: 2px; max-width: 400px; margin-left: auto; margin-right: auto; opacity: 1;">
                        <!-- Centered Flex Row for Camera -->
                        <div style="display: flex; flex-direction: column; align-items: center; justify-content: flex-start; max-width: 800px; margin: 0 auto; flex-wrap: wrap;">
                            <!-- QR Scanner Card -->
                            <div class="card mb-2" style="max-width: 420px; min-width: 320px;">
                                <div class="card-header bg-white py-2 px-3">
                                    <h6 class="mb-0" style="font-size: 0.95rem;">
                                        <i class="fas fa-qrcode me-2"></i>
                                        Scan QR Code
                                    </h6>
                                </div>
                                <div class="card-body text-center p-2">
                                    <div id="qr-reader" style="width: 320px; margin: 0 auto;"></div>
                                    <div id="camera-error" class="alert alert-danger mt-2" style="display:none; font-size: 0.9rem;"></div>
                                    <div class="mt-2">
                                        <label for="qr-image-upload" class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-upload me-2"></i>Upload QR Image
                                        </label>
                                        <input type="file" id="qr-image-upload" accept="image/*" style="display:none;">
                                    </div>
                                    <div id="upload-error" class="alert alert-danger mt-2" style="display:none; font-size: 0.9rem;"></div>
                                </div>
                            </div>
                            <!-- Centered Manual Input Directly Below Camera -->
                            <div class="d-flex justify-content-center align-items-center" style="min-height: 100vh;">
                                <form id="attendance-form" method="POST" action="{{ route('attendance.scanInput') }}"
                                    class="d-flex flex-column align-items-center gap-3 w-100"
                                    style="margin-bottom: 0; max-width: 320px;">
                                    
                                    @csrf
                            
                                    <input type="hidden" name="schedule_id" id="selected_schedule_id" value="{{ $activeSchedules->first()->id }}">
                            
                                    <div class="d-flex flex-column align-items-center w-100" style="gap: 12px;">
                                        <input type="text"
                                            class="form-control form-control-lg text-center @error('student_id') is-invalid @enderror"
                                            id="student_id" name="student_id" placeholder="Enter Student ID" required autofocus
                                            style="font-size: 1.1rem; width: 100%;">
                            
                                        <div class="w-100 d-flex justify-content-center">
                                            <button type="submit"
                                                class="btn btn-primary btn-lg d-flex justify-content-center align-items-center"
                                                style="width: 60%; max-width: 220px; font-weight: bold;">
                                                <i class="fas fa-paper-plane me-1"></i>Submit
                                            </button>
                                        </div>
                                    </div>
                                </form>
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
    // Schedule selection handling
    const scheduleSelectors = document.querySelectorAll('.schedule-selector');
    const selectedScheduleInput = document.getElementById('selected_schedule_id');
    const listGroupItems = document.querySelectorAll('.list-group-item');

    scheduleSelectors.forEach(selector => {
        selector.addEventListener('change', function() {
            // Update hidden input
            selectedScheduleInput.value = this.value;
            
            // Update active state of list items
            listGroupItems.forEach(item => {
                item.classList.remove('active');
            });
            this.closest('.list-group-item').classList.add('active');
        });
    });

    // QR Scanner setup
    const html5QrcodeScanner = new Html5QrcodeScanner(
        "qr-reader", { fps: 10, qrbox: 250 });

    function onScanSuccess(decodedText, decodedResult) {
        // Get the selected schedule ID
        const scheduleId = document.getElementById('selected_schedule_id').value;
        
        // Set the scanned value to the input
        document.getElementById('student_id').value = decodedText;
        
        // Submit the form
        document.getElementById('attendance-form').submit();
    }

    function onScanError(errorMessage) {
        // handle scan error
    }

    html5QrcodeScanner.render(onScanSuccess, onScanError);

    // QR Image Upload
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
                        // Use html5-qrcode to scan image
                        const qr = new Html5Qrcode("qr-reader-temp");
                        qr.scanFile(file, true)
                            .then(decodedText => {
                                document.getElementById('student_id').value = decodedText;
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