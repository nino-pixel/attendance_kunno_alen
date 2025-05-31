@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="flex flex-col items-center justify-center space-y-8">
                    <!-- Header -->
                    <div class="text-center w-full">
                        <h2 class="text-3xl font-bold text-gray-800 mb-2">Scan Attendance</h2>
                        <p class="text-gray-600">Scan student QR code to mark attendance</p>
                    </div>

                    <!-- Responsive Row: Schedule | Scanner/Input -->
                    <div class="w-full flex flex-col md:flex-row items-center justify-center gap-8">
                        <!-- Schedule Info -->
                        <div class="w-full md:w-1/2 flex justify-center mb-6 md:mb-0">
                            <div class="text-center">
                                {!! $scheduleHtml ?? '' !!}
                            </div>
                        </div>

                        <!-- Scanner and Manual Input -->
                        <div class="w-full md:w-1/2 flex flex-col items-center">
                            <div class="bg-gray-50 rounded-lg p-6 shadow-inner flex justify-center mb-4 w-full">
                                <div id="reader" class="w-full max-w-xs sm:max-w-sm md:max-w-md lg:max-w-lg" style="margin: 0 auto;"></div>
                            </div>
                            <form class="flex flex-col sm:flex-row items-center w-full max-w-md gap-2" method="POST" action="{{ route('attendance.manual') }}">
                                @csrf
                                <label class="mb-2 sm:mb-0 sm:mr-2 whitespace-nowrap">Or Enter Student ID Manually</label>
                                <input type="text" name="student_id" placeholder="Enter Student ID" class="border rounded px-4 py-2 flex-1" required>
                                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded w-full sm:w-auto">Submit Attendance</button>
                            </form>
                        </div>
                    </div>

                    <!-- Status Messages -->
                    <div id="status-message" class="text-center text-lg font-medium"></div>

                    <!-- Recent Scans -->
                    <div class="w-full max-w-2xl mx-auto">
                        <h3 class="text-xl font-semibold text-gray-800 mb-4 text-center">Recent Scans</h3>
                        <div class="bg-white rounded-lg shadow overflow-hidden">
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Student ID</th>
                                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Time</th>
                                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200" id="scan-results">
                                        <!-- Results will be populated here -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://unpkg.com/html5-qrcode"></script>
<script>
    function onScanSuccess(decodedText, decodedResult) {
        // Play success sound
        let audio = new Audio('/sounds/beep.mp3');
        audio.play();

        // Send scan result to server
        fetch('/attendance/scan', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                student_id: decodedText
            })
        })
        .then(response => response.json())
        .then(data => {
            // Show status message
            const statusDiv = document.getElementById('status-message');
            if (data.success) {
                statusDiv.className = 'text-center text-lg font-medium text-green-600';
                statusDiv.textContent = `✅ ${data.message}`;
            } else {
                statusDiv.className = 'text-center text-lg font-medium text-red-600';
                statusDiv.textContent = `❌ ${data.message}`;
            }

            // Add to recent scans
            const tbody = document.getElementById('scan-results');
            const row = document.createElement('tr');
            row.className = data.success ? 'bg-green-50' : 'bg-red-50';
            row.innerHTML = `
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 text-center">${data.student_id || '-'}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">${data.name || '-'}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">${new Date().toLocaleTimeString()}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm ${data.success ? 'text-green-600' : 'text-red-600'} text-center">
                    ${data.success ? 'Success' : 'Failed'}
                </td>
            `;
            tbody.insertBefore(row, tbody.firstChild);

            // Keep only last 5 results
            while (tbody.children.length > 5) {
                tbody.removeChild(tbody.lastChild);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            const statusDiv = document.getElementById('status-message');
            statusDiv.className = 'text-center text-lg font-medium text-red-600';
            statusDiv.textContent = '❌ Error processing scan';
        });
    }

    function onScanFailure(error) {
        // Handle scan failure, usually ignore
        console.warn(`QR code scan error: ${error}`);
    }

    let html5QrcodeScanner = new Html5QrcodeScanner(
        "reader",
        { 
            fps: 10,
            qrbox: { width: 400, height: 400 },
            aspectRatio: 1.0,
            showTorchButtonIfSupported: true,
            showZoomSliderIfSupported: true,
            defaultZoomValueIfSupported: 2
        },
        false
    );
    html5QrcodeScanner.render(onScanSuccess, onScanFailure);
</script>
@endpush
@endsection 