@extends('layouts.app')

@section('content')
<div class="container-fluid min-vh-100 d-flex justify-content-center align-items-center" style="background: #f9f9f9;">
    <div class="row justify-content-center w-100">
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
                        @php $count = $activeSchedules->count(); $now = \Carbon\Carbon::now(); @endphp
                        <div class="mb-2 mt-1">
                            @if($count === 1 || $count === 2)
                                <div class="d-flex justify-content-center align-items-start gap-3 flex-wrap">
                                    @foreach($activeSchedules as $schedule)
                                        @php
                                            $timeInStart = \Carbon\Carbon::parse($schedule->time_in_start);
                                            $timeInEnd = \Carbon\Carbon::parse($schedule->time_in_end);
                                            $timeOutStart = \Carbon\Carbon::parse($schedule->time_out_start);
                                            $timeOutEnd = \Carbon\Carbon::parse($schedule->time_out_end);
                                            $window = $now->between($timeInStart, $timeInEnd) ? 'Time In Window' : ($now->between($timeOutStart, $timeOutEnd) ? 'Time Out Window' : 'Out of Window');
                                        @endphp
                                        <div class="card p-1 m-0" style="min-width:220px; max-width:320px; font-size:0.95rem; box-shadow:0 1px 2px #0001;">
                                            <div class="card-body p-2 text-center">
                                                <div class="badge bg-info text-dark mb-1" style="font-size:0.80rem;">{{ $window }}</div>
                                                <div class="fw-bold mb-1" style="font-size:1.05rem;">{{ $schedule->subject }}</div>
                                                <div class="mb-1"><i class="fas fa-sign-in-alt me-1"></i>{{ $timeInStart->format('H:i') }} - {{ $timeInEnd->format('H:i') }}</div>
                                                <div class="mb-1"><i class="fas fa-sign-out-alt me-1"></i>{{ $timeOutStart->format('H:i') }} - {{ $timeOutEnd->format('H:i') }}</div>
                                                <div class="form-check d-flex justify-content-center mt-2">
                                                    <input class="form-check-input schedule-selector" type="radio" name="schedule_id" value="{{ $schedule->id }}" @if($loop->first) checked @endif>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @elseif($count > 2)
                                <div class="row justify-content-center">
                                    @foreach($activeSchedules as $schedule)
                                        @php
                                            $timeInStart = \Carbon\Carbon::parse($schedule->time_in_start);
                                            $timeInEnd = \Carbon\Carbon::parse($schedule->time_in_end);
                                            $timeOutStart = \Carbon\Carbon::parse($schedule->time_out_start);
                                            $timeOutEnd = \Carbon\Carbon::parse($schedule->time_out_end);
                                            $window = $now->between($timeInStart, $timeInEnd) ? 'Time In Window' : ($now->between($timeOutStart, $timeOutEnd) ? 'Time Out Window' : 'Out of Window');
                                        @endphp
                                        <div class="col-12 col-sm-6 col-md-4 d-flex justify-content-center mb-2">
                                            <div class="card p-1 m-0 w-100" style="min-width:220px; max-width:320px; font-size:0.95rem; box-shadow:0 1px 2px #0001;">
                                                <div class="card-body p-2 text-center">
                                                    <div class="badge bg-info text-dark mb-1" style="font-size:0.80rem;">{{ $window }}</div>
                                                    <div class="fw-bold mb-1" style="font-size:1.05rem;">{{ $schedule->subject }}</div>
                                                    <div class="mb-1"><i class="fas fa-sign-in-alt me-1"></i>{{ $timeInStart->format('H:i') }} - {{ $timeInEnd->format('H:i') }}</div>
                                                    <div class="mb-1"><i class="fas fa-sign-out-alt me-1"></i>{{ $timeOutStart->format('H:i') }} - {{ $timeOutEnd->format('H:i') }}</div>
                                                    <div class="form-check d-flex justify-content-center mt-2">
                                                        <input class="form-check-input schedule-selector" type="radio" name="schedule_id" value="{{ $schedule->id }}" @if($loop->first) checked @endif>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endify
                        </div>
                        <hr class="my-4" style="border-top: 2px solid #fbbf24; border-radius: 2px; max-width: 400px; margin: 0 auto; opacity: 1;">

                        <div class="d-flex justify-content-center align-items-start gap-4" style="width: 100%; flex-wrap: wrap;">
                            <!-- QR Scanner -->
                            <div class="card mb-3" style="max-width: 420px; min-width: 320px;">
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

                            <!-- Manual Input -->
                            <div class="card mb-3" style="max-width: 420px; min-width: 320px;">
                                <div class="card-header bg-white py-2 px-3">
                                    <h6 class="mb-0" style="font-size: 0.95rem;">
                                        <i class="fas fa-keyboard me-2"></i>
                                        Manual Input
                                    </h6>
                                </div>
                                <div class="card-body text-center p-3">
                                    <form id="attendance-form" method="POST" action="{{ route('attendance.scanInput') }}">
                                        @csrf
                                        <div class="mb-3">
                                            <input type="text" name="student_id" class="form-control form-control-lg text-center" placeholder="Enter Student ID" required autofocus style="font-size: 1.1rem;">
                                        </div>
                                        <button type="submit" class="btn btn-primary btn-lg d-flex justify-content-center align-items-center mx-auto" style="width: 60%; max-width: 220px; font-weight:bold;">
                                            <i class="fas fa-paper-plane me-1"></i>Submit
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center my-4">
                            <div class="alert alert-info" style="font-size: 0.95rem;">
                                <i class="fas fa-info-circle me-2"></i>No active schedules available.
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
