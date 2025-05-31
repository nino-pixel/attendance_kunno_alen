@extends('layouts.app')

@section('content')
<!-- Add the delete confirmation modal component -->
<x-delete-confirmation-modal 
    title="Delete Record"
    text="Are you sure you want to delete this record? This action cannot be undone."
    confirmButtonText="Yes, delete it!"
    cancelButtonText="Cancel"
    formId="delete-form"
/>

<div class="min-h-screen bg-[repeating-dots] bg-gray-50 py-6 px-2 md:px-8" style="background: repeating-linear-gradient(135deg, #f3f4f6 0 2px, transparent 2px 40px), repeating-linear-gradient(45deg, #f3f4f6 0 2px, transparent 2px 40px), #fff;">
    <!-- Quick Actions Bar -->
    <div class="flex flex-col md:flex-row gap-2 mb-4">
        <div class="flex-1">
            <div class="bg-white rounded-lg shadow-sm px-6 py-2 flex items-center font-semibold text-gray-800 text-base">Quick Actions</div>
        </div>
    </div>
    <div class="flex flex-col md:flex-row gap-2 mb-6">
        <a href="{{ route('attendance.scan') }}" class="flex-1 flex items-center justify-center px-4 py-3 rounded-lg font-semibold text-white text-base shadow transition-colors duration-200 bg-orange-500 hover:bg-orange-600">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v4m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
            Scan Attendance
        </a>
        <a href="{{ route('attendance.downloadReport') }}" class="flex-1 flex items-center justify-center px-4 py-3 rounded-lg font-semibold text-white text-base shadow transition-colors duration-200 bg-orange-400 hover:bg-orange-500">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            Download Report
        </a>
        <a href="{{ route('schedules.index') }}" class="flex-1 flex items-center justify-center px-4 py-3 rounded-lg font-semibold text-white text-base shadow transition-colors duration-200 bg-orange-300 hover:bg-orange-400">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            Manage Schedules
        </a>
    </div>

    <!-- Stats Cards Row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 mb-4">
        <div class="bg-white rounded-lg shadow-md p-4 flex flex-col items-center">
            <div class="bg-orange-100 text-orange-500 rounded-full p-2 mb-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
            </div>
            <div class="text-2xl font-bold text-gray-800">{{ $todayStats['total'] }}</div>
            <div class="text-xs text-gray-500">Total Students</div>
        </div>
        <div class="bg-white rounded-lg shadow-md p-4 flex flex-col items-center">
            <div class="bg-orange-100 text-orange-500 rounded-full p-2 mb-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div class="text-2xl font-bold text-gray-800">{{ $todayStats['time_in'] }}</div>
            <div class="text-xs text-gray-500">Students Checked In</div>
        </div>
        <div class="bg-white rounded-lg shadow-md p-4 flex flex-col items-center">
            <div class="bg-orange-100 text-orange-500 rounded-full p-2 mb-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div class="text-2xl font-bold text-gray-800">{{ $todayStats['time_out'] }}</div>
            <div class="text-xs text-gray-500">Students Checked Out</div>
        </div>
        <div class="bg-white rounded-lg shadow-md p-4 flex flex-col items-center">
            <div class="bg-orange-100 text-orange-500 rounded-full p-2 mb-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            </div>
            <div class="text-2xl font-bold text-gray-800">{{ $todayStats['active_schedule'] ? 'Yes' : 'No' }}</div>
            <div class="text-xs text-gray-500">{{ $todayStats['current_schedule'] ?? 'No Schedule' }}</div>
        </div>
    </div>

    <!-- Charts Section -->
    <hr class="border-t-2 border-orange-200 mb-4">
    @if(empty($charts))
        <div class="flex justify-center mb-4 w-full">
            <div class="bg-white rounded-lg shadow-md p-4 flex flex-col items-center justify-center w-full max-w-md">
                <p class="text-gray-500 text-sm">No attendance data available for charts</p>
            </div>
        </div>
    @elseif(count($charts) === 1)
        <div class="flex justify-center mb-4 w-full">
            <div class="dashboard-chart-card bg-white rounded-lg shadow-md p-4 flex flex-col w-full max-w-md">
                <h4 class="text-sm font-semibold text-orange-600 mb-2 truncate">{{ $charts[0]['schedule']->subject }}</h4>
                <div class="relative flex-1 w-full min-w-0">
                    <canvas id="attendanceTrendsChart0" class="dashboard-chart-canvas"></canvas>
                </div>
            </div>
        </div>
    @elseif(count($charts) === 2)
        <div class="flex justify-center gap-6 mb-4 w-full">
            @foreach($charts as $i => $chart)
                <div class="dashboard-chart-card bg-white rounded-lg shadow-md p-4 flex flex-col w-full max-w-md">
                    <h4 class="text-sm font-semibold text-orange-600 mb-2 truncate">{{ $chart['schedule']->subject }}</h4>
                    <div class="relative flex-1 w-full min-w-0">
                        <canvas id="attendanceTrendsChart{{ $i }}" class="dashboard-chart-canvas"></canvas>
                    </div>
                </div>
            @endforeach
        </div>
    @elseif(count($charts) > 3)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-4 w-full">
            @foreach(array_slice($charts, 0, 3) as $i => $chart)
                <div class="dashboard-chart-card bg-white rounded-lg shadow-md p-4 flex flex-col flex-1">
                    <h4 class="text-sm font-semibold text-orange-600 mb-2 truncate">{{ $chart['schedule']->subject }}</h4>
                    <div class="relative flex-1 w-full min-w-0">
                        <canvas id="attendanceTrendsChart{{ $i }}" class="dashboard-chart-canvas"></canvas>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="flex justify-center gap-6 mb-4 w-full">
            @foreach(array_slice($charts, 3) as $j => $chart)
                <div class="dashboard-chart-card bg-white rounded-lg shadow-md p-4 flex flex-col w-full max-w-md">
                    <h4 class="text-sm font-semibold text-orange-600 mb-2 truncate">{{ $chart['schedule']->subject }}</h4>
                    <div class="relative flex-1 w-full min-w-0">
                        <canvas id="attendanceTrendsChart{{ $j + 3 }}" class="dashboard-chart-canvas"></canvas>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-4 w-full">
            @foreach($charts as $i => $chart)
                <div class="dashboard-chart-card bg-white rounded-lg shadow-md p-4 flex flex-col flex-1">
                    <h4 class="text-sm font-semibold text-orange-600 mb-2 truncate">{{ $chart['schedule']->subject }}</h4>
                    <div class="relative flex-1 w-full min-w-0">
                        <canvas id="attendanceTrendsChart{{ $i }}" class="dashboard-chart-canvas"></canvas>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
    <hr class="border-t-2 border-orange-200 mt-4 mb-4">

    <!-- Recent Attendance -->
    <div class="bg-white rounded-lg shadow-md mb-4">
        <div class="px-6 py-3 border-b border-gray-200 flex justify-between items-center">
            <h3 class="text-base font-semibold text-gray-800">Recent Attendance</h3>
            <a href="{{ route('attendance.index') }}" class="text-xs text-orange-600 hover:text-orange-700">View All</a>
        </div>
        <div class="p-3">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-xs">
                    <thead>
                        <tr>
                            <th class="px-3 py-2 bg-gray-50 text-left font-medium text-gray-500 uppercase tracking-wider">Student</th>
                            <th class="px-3 py-2 bg-gray-50 text-left font-medium text-gray-500 uppercase tracking-wider">Schedule</th>
                            <th class="px-3 py-2 bg-gray-50 text-left font-medium text-gray-500 uppercase tracking-wider">Time In</th>
                            <th class="px-3 py-2 bg-gray-50 text-left font-medium text-gray-500 uppercase tracking-wider">Time Out</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($recentAttendance->take(5) as $record)
                        <tr>
                            <td class="px-3 py-2 whitespace-nowrap text-xs text-gray-900">{{ $record->student->name }}</td>
                            <td class="px-3 py-2 whitespace-nowrap text-xs text-gray-900">{{ $record->schedule->subject }}</td>
                            <td class="px-3 py-2 whitespace-nowrap text-xs text-gray-900">{{ $record->time_in ? \Carbon\Carbon::parse($record->time_in)->format('h:i A') : '-' }}</td>
                            <td class="px-3 py-2 whitespace-nowrap text-xs text-gray-900">{{ $record->time_out ? \Carbon\Carbon::parse($record->time_out)->format('h:i A') : '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    @if(!empty($charts))
        @foreach($charts as $i => $chart)
            (function() {
                const ctx = document.getElementById('attendanceTrendsChart{{ $i }}').getContext('2d');
                const slotLabels = @json($chart['slotLabels'] ?? []);
                const slotData = @json($chart['slotData'] ?? []);
                
                // Check if we have valid data
                if (!slotLabels.length || !slotData.length) {
                    return;
                }

                const timeInData = slotData.map(trend => trend.time_in_count || 0);
                const timeOutData = slotData.map(trend => trend.time_out_count || 0);

                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: slotLabels,
                        datasets: [
                            {
                                label: 'Time In',
                                data: timeInData,
                                borderColor: 'rgb(59, 130, 246)',
                                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                                tension: 0.4,
                                fill: true,
                                pointRadius: 2,
                                borderWidth: 2
                            },
                            {
                                label: 'Time Out',
                                data: timeOutData,
                                borderColor: 'rgb(239, 68, 68)',
                                backgroundColor: 'rgba(239, 68, 68, 0.1)',
                                tension: 0.4,
                                fill: true,
                                pointRadius: 2,
                                borderWidth: 2
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'top',
                                align: 'end',
                                labels: {
                                    boxWidth: 10,
                                    padding: 8,
                                    font: { size: 10 }
                                }
                            },
                            title: {
                                display: false
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    stepSize: 1,
                                    precision: 0,
                                    font: { size: 10 }
                                },
                                grid: {
                                    drawBorder: false
                                }
                            },
                            x: {
                                grid: {
                                    display: false
                                },
                                ticks: {
                                    maxRotation: 45,
                                    minRotation: 45,
                                    font: { size: 10 }
                                }
                            }
                        },
                        layout: {
                            padding: {
                                top: 4,
                                right: 4,
                                bottom: 4,
                                left: 4
                            }
                        }
                    }
                });
            })();
        @endforeach
    @endif
});
</script>
@endpush

<style>
.dashboard-chart-card {
  width: 100% !important;
  min-width: 0 !important;
  height: 100% !important;
  display: flex;
  flex-direction: column;
}
.dashboard-chart-canvas {
  width: 100% !important;
  height: 220px !important;
  min-width: 0 !important;
  display: block;
}
</style>
@endsection 