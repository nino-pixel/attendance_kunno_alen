@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="max-w-6xl mx-auto px-4 py-8">
        <!-- Header -->
        <div class="mb-6">
            <h1 class="text-2xl font-semibold text-gray-800">Attendance Scanner</h1>
            <p class="text-gray-600 mt-1">Scan QR code or enter student ID manually</p>
        </div>

        @if($activeSchedules->count() > 0)
            <!-- Schedule Selection - Always at Top -->
            <div class="bg-white rounded-lg shadow-sm mb-6 p-6">
                <h2 class="text-lg font-medium text-gray-800 mb-4">Active Schedules</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($activeSchedules as $schedule)
                        <label class="relative flex flex-col bg-gray-50 p-4 rounded-lg border-2 cursor-pointer transition-all duration-200
                            {{ $loop->first ? 'border-orange-500' : 'border-gray-200 hover:border-orange-300' }}">
                            <input type="radio" name="schedule_id" value="{{ $schedule->id }}"
                                class="schedule-selector absolute opacity-0"
                                {{ $loop->first ? 'checked' : '' }}>
                            <div class="font-medium text-gray-800 mb-2">{{ $schedule->subject }}</div>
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
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- Main Content Area -->
            <div class="grid grid-cols-1 gap-6">
                <!-- QR Scanner - Larger Display -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h2 class="text-lg font-medium text-gray-800 mb-4">QR Scanner</h2>
                    <div class="flex justify-center">
                        <div id="qr-reader" class="w-full max-w-2xl aspect-square"></div>
                    </div>
                </div>

                <!-- Manual Input - Below Scanner -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h2 class="text-lg font-medium text-gray-800 mb-4">Manual Input</h2>
                    <form id="attendance-form" method="POST" action="{{ route('attendance.scanInput') }}" class="flex gap-4">
                        @csrf
                        <input type="hidden" name="schedule_id" id="selected_schedule_id" value="{{ $activeSchedules->first()->id }}">
                        <input type="text" 
                               class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-200 focus:border-orange-500 transition-colors duration-200" 
                               id="student_id" 
                               name="student_id" 
                               placeholder="Enter Student ID"
                               required>
                        <button type="submit" 
                                class="px-6 py-2 bg-orange-500 hover:bg-orange-600 text-white rounded-lg transition-colors duration-200">
                            Submit
                        </button>
                    </form>
                </div>
            </div>

            <!-- Status Messages -->
            @if(session('success'))
                <div class="mt-6 p-4 bg-green-50 border border-green-200 rounded-lg">
                    <p class="text-green-700">{{ session('success') }}</p>
                </div>
            @endif

            @if(session('error'))
                <div class="mt-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                    <p class="text-red-700">{{ session('error') }}</p>
                </div>
            @endif

        @else
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                <p class="text-yellow-700">No active schedules at this time.</p>
            </div>
        @endif
    </div>
</div>

@if($activeSchedules->count() > 0)
<script src="{{ asset('js/html5-qrcode.min.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Schedule selection handling
    const scheduleSelectors = document.querySelectorAll('.schedule-selector');
    const selectedScheduleInput = document.getElementById('selected_schedule_id');

    scheduleSelectors.forEach(selector => {
        selector.addEventListener('change', function() {
            // Update hidden input
            selectedScheduleInput.value = this.value;
            
            // Update visual selection
            document.querySelectorAll('.schedule-selector').forEach(radio => {
                const card = radio.closest('label');
                if (radio === this) {
                    card.classList.remove('border-gray-200', 'hover:border-orange-300');
                    card.classList.add('border-orange-500');
                } else {
                    card.classList.remove('border-orange-500');
                    card.classList.add('border-gray-200', 'hover:border-orange-300');
                }
            });
        });
    });

    // QR Scanner setup with larger display
    const html5QrcodeScanner = new Html5QrcodeScanner(
        "qr-reader",
        { 
            fps: 10,
            qrbox: { width: 400, height: 400 },
            aspectRatio: 1.0,
            showTorchButtonIfSupported: true,
            showZoomSliderIfSupported: true,
            defaultZoomValueIfSupported: 2
        }
    );

    function onScanSuccess(decodedText, decodedResult) {
        // Get the selected schedule ID
        const scheduleId = document.getElementById('selected_schedule_id').value;
        
        // Send the scan result to the server
        fetch('/attendance/scan', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                student_id: decodedText,
                schedule_id: scheduleId
            })
        })
        .then(response => response.json())
        .then(data => {
            // Play success sound
            let audio = new Audio('/sounds/beep.mp3');
            audio.play();

            // Show status message
            const messageDiv = document.createElement('div');
            messageDiv.className = data.success 
                ? 'fixed top-4 right-4 p-4 bg-green-50 border border-green-200 rounded-lg shadow-lg'
                : 'fixed top-4 right-4 p-4 bg-red-50 border border-red-200 rounded-lg shadow-lg';
            messageDiv.innerHTML = `<p class="${data.success ? 'text-green-700' : 'text-red-700'}">${data.message}</p>`;
            document.body.appendChild(messageDiv);

            // Remove message after 3 seconds
            setTimeout(() => {
                messageDiv.remove();
            }, 3000);
        })
        .catch(error => {
            console.error('Error:', error);
        });
    }

    function onScanFailure(error) {
        // Handle scan failure silently
        console.warn(`QR code scan error: ${error}`);
    }

    html5QrcodeScanner.render(onScanSuccess, onScanFailure);
});
</script>
@endif

@endsection 