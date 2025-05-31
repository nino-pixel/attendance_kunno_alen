@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <!-- Back Button -->
        <div class="mb-4">
            <a href="{{ route('dashboard') }}" class="inline-flex items-center text-gray-600 hover:text-gray-800">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to Dashboard
            </a>
        </div>

        <!-- Main Content -->
        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
            <!-- Header -->
            <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
                <h1 class="text-xl font-semibold text-gray-800">Scan Attendance</h1>
            </div>

            @if($activeSchedules->count() > 0)
                <!-- Schedule Selection - Always at Top -->
                <div class="px-6 py-4 border-b border-gray-200 bg-white">
                    <div class="flex flex-wrap justify-center gap-4">
                        @foreach($activeSchedules as $schedule)
                            <div class="flex-shrink-0">
                                <div class="p-4 rounded-lg border-2 {{ $schedule->id == $activeSchedules->first()->id ? 'border-orange-500 bg-orange-50' : 'border-gray-200' }}">
                                    <div class="font-semibold text-gray-800 mb-2">{{ $schedule->subject }}</div>
                                    <div class="text-sm text-gray-600">
                                        <div class="flex items-center mb-1">
                                            <svg class="w-4 h-4 mr-2 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            Time In: {{ Carbon\Carbon::parse($schedule->time_in_start)->format('H:i') }} - {{ Carbon\Carbon::parse($schedule->time_in_end)->format('H:i') }}
                                        </div>
                                        <div class="flex items-center">
                                            <svg class="w-4 h-4 mr-2 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            Time Out: {{ Carbon\Carbon::parse($schedule->time_out_start)->format('H:i') }} - {{ Carbon\Carbon::parse($schedule->time_out_end)->format('H:i') }}
                                        </div>
                                    </div>
                                    <div class="mt-2">
                                        <input type="radio" name="schedule_id" value="{{ $schedule->id }}" class="schedule-selector hidden" {{ $schedule->id == $activeSchedules->first()->id ? 'checked' : '' }}>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Camera Display - Centered and Larger -->
                <div class="px-6 py-4">
                    <div class="max-w-2xl mx-auto">
                        <!-- Status Messages -->
                        @if(session('error'))
                            <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                                <div class="flex items-center text-red-700">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    {{ session('error') }}
                                </div>
                            </div>
                        @endif
                        @if(session('success'))
                            <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-lg">
                                <div class="flex items-center text-green-700">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    {{ session('success') }}
                                </div>
                            </div>
                        @endif

                        <!-- QR Scanner -->
                        <div class="bg-gray-50 rounded-lg p-4 mb-6">
                            <div id="qr-reader" class="mx-auto" style="width: 100%; max-width: 640px; height: 480px;"></div>
                        </div>

                        <!-- Manual Input - Below Camera -->
                        <div class="max-w-xl mx-auto">
                            <form id="attendance-form" method="POST" action="{{ route('attendance.scanInput') }}" class="flex gap-3">
                                @csrf
                                <input type="hidden" name="schedule_id" id="selected_schedule_id" value="{{ $activeSchedules->first()->id }}">
                                <input type="text" 
                                       class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500" 
                                       id="student_id" 
                                       name="student_id" 
                                       placeholder="Enter Student ID"
                                       required>
                                <button type="submit" 
                                        class="px-6 py-2 bg-orange-500 hover:bg-orange-600 text-white rounded-lg transition-colors duration-200 flex items-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 9l3 3m0 0l-3 3m3-3H8m13 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Submit
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @else
                <div class="p-6 text-center">
                    <div class="inline-flex items-center p-4 bg-yellow-50 text-yellow-700 rounded-lg">
                        <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                        No active schedules at this time.
                    </div>
                </div>
            @endif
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
    const scheduleCards = document.querySelectorAll('.schedule-card');

    scheduleSelectors.forEach(selector => {
        selector.addEventListener('change', function() {
            selectedScheduleInput.value = this.value;
            
            // Update visual selection
            document.querySelectorAll('[name="schedule_id"]').forEach(radio => {
                const card = radio.closest('.border-2');
                if (card) {
                    if (radio.checked) {
                        card.classList.remove('border-gray-200');
                        card.classList.add('border-orange-500', 'bg-orange-50');
                    } else {
                        card.classList.remove('border-orange-500', 'bg-orange-50');
                        card.classList.add('border-gray-200');
                    }
                }
            });
        });
    });

    // QR Scanner setup with larger viewport
    const html5QrcodeScanner = new Html5QrcodeScanner(
        "qr-reader",
        { 
            fps: 10,
            qrbox: { width: 400, height: 400 },
            aspectRatio: 1.0
        }
    );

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
});
</script>
@endif

@endsection 