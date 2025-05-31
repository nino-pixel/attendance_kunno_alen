@extends('layouts.app')

@section('content')
<!-- Add the modal at the top level of the content -->
<div x-data="{ showReportModal: false }" class="min-h-screen bg-brand-50">
    <!-- Report Download Modal -->
    <div x-show="showReportModal" 
         class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity z-50"
         x-transition:enter="ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
        <div class="fixed inset-0 z-50 overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-3xl"
                     x-transition:enter="ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                     x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                     x-transition:leave="ease-in duration-200"
                     x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                     x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
                    
                    <!-- Modal Content -->
                    <div class="bg-white px-4 pb-4 pt-5 sm:p-6">
                        <div class="flex justify-between items-start">
                            <!-- Left Logo -->
                            <img src="{{ asset('images/isu-logo-colored.png') }}" alt="ISU Colored Logo" class="h-24 w-24 object-contain">
                            
                            <!-- Center Text -->
                            <div class="text-center flex-1 px-4">
                                <p class="text-sm text-gray-600">Republic of the Philippines</p>
                                <h2 class="text-xl font-bold text-gray-800 mt-1">ISABELA STATE UNIVERSITY</h2>
                                <p class="text-sm text-gray-600 mt-1">Echague, Isabela</p>
                            </div>
                            
                            <!-- Right Logo -->
                            <img src="{{ asset('images/isu-logo-white.png') }}" alt="ISU White Logo" class="h-24 w-24 object-contain">
                        </div>

                        <!-- Report Options -->
                        <div class="mt-8 space-y-4">
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <h3 class="text-lg font-medium text-gray-900 mb-4">Report Options</h3>
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Date Range</label>
                                        <div class="mt-1 flex space-x-4">
                                            <input type="date" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-brand-300 focus:ring focus:ring-brand-200 focus:ring-opacity-50">
                                            <input type="date" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-brand-300 focus:ring focus:ring-brand-200 focus:ring-opacity-50">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Report Type</label>
                                        <select class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-brand-300 focus:ring focus:ring-brand-200 focus:ring-opacity-50">
                                            <option>Daily Attendance Report</option>
                                            <option>Weekly Summary</option>
                                            <option>Monthly Overview</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Footer -->
                    <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                        <button type="button" 
                                class="inline-flex w-full justify-center rounded-md bg-brand-300 px-3 py-2 text-sm font-medium text-white shadow-sm hover:bg-brand-200 sm:ml-3 sm:w-auto"
                                onclick="window.location.href='{{ route('attendance.download-report') }}'">
                            Download Report
                        </button>
                        <button type="button" 
                                class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-medium text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto"
                                @click="showReportModal = false">
                            Cancel
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container mx-auto px-4 py-12">
        <div class="max-w-6xl mx-auto">
            <div class="flex flex-col items-center space-y-4 mb-12">
                <h1 class="text-3xl font-bold text-gray-800">Dashboard Overview</h1>
                <p class="text-gray-600">{{ now()->format('l, F j, Y') }}</p>
            </div>
            
            <!-- Statistics Cards -->
            <div class="relative">
                <!-- Mobile Scroll Indicator -->
                <div class="md:hidden absolute right-0 top-1/2 transform -translate-y-1/2 z-10">
                    <div class="bg-gradient-to-l from-brand-50 to-transparent w-8 h-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-brand-300 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </div>
                </div>
                
                <!-- Cards Container with Horizontal Scroll on Mobile -->
                <div class="flex overflow-x-auto md:grid md:grid-cols-4 gap-6 pb-4 md:pb-0 snap-x snap-mandatory scrollbar-hide">
                    <!-- Total Students Card -->
                    <div class="flex-none w-[280px] md:w-auto bg-white rounded-xl shadow-md overflow-hidden group hover:shadow-lg transition-all duration-300 snap-start">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <div class="bg-brand-50 text-brand-300 rounded-full p-3 group-hover:scale-110 transition-transform duration-300">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                    </svg>
                                </div>
                                @if(isset($studentsTrend) && $studentsTrend > 0)
                                <span class="text-green-500 text-sm font-medium">
                                    <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                                    </svg>
                                    {{ $studentsTrend }}%
                                </span>
                                @endif
                            </div>
                            <div class="space-y-2">
                                <p class="text-4xl font-bold text-gray-800">{{ $totalStudents }}</p>
                                <p class="text-sm font-medium text-gray-600">Total Students</p>
                            </div>
                        </div>
                        <div class="h-1 w-full bg-brand-100"></div>
                    </div>

                    <!-- Checked In Card -->
                    <div class="flex-none w-[280px] md:w-auto bg-white rounded-xl shadow-md overflow-hidden group hover:shadow-lg transition-all duration-300 snap-start">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <div class="bg-green-50 text-green-500 rounded-full p-3 group-hover:scale-110 transition-transform duration-300">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <span class="text-sm font-medium text-gray-500">Today</span>
                            </div>
                            <div class="space-y-2">
                                <p class="text-4xl font-bold text-gray-800">{{ $studentsCheckedIn ?? 0 }}</p>
                                <p class="text-sm font-medium text-gray-600">Students Checked In</p>
                            </div>
                        </div>
                        <div class="h-1 w-full bg-green-100"></div>
                    </div>

                    <!-- Checked Out Card -->
                    <div class="flex-none w-[280px] md:w-auto bg-white rounded-xl shadow-md overflow-hidden group hover:shadow-lg transition-all duration-300 snap-start">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <div class="bg-red-50 text-red-500 rounded-full p-3 group-hover:scale-110 transition-transform duration-300">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <span class="text-sm font-medium text-gray-500">Today</span>
                            </div>
                            <div class="space-y-2">
                                <p class="text-4xl font-bold text-gray-800">{{ $studentsCheckedOut ?? 0 }}</p>
                                <p class="text-sm font-medium text-gray-600">Students Checked Out</p>
                            </div>
                        </div>
                        <div class="h-1 w-full bg-red-100"></div>
                    </div>

                    <!-- Active Schedule Card -->
                    <div class="flex-none w-[280px] md:w-auto bg-white rounded-xl shadow-md overflow-hidden group hover:shadow-lg transition-all duration-300 snap-start">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <div class="bg-blue-50 text-blue-500 rounded-full p-3 group-hover:scale-110 transition-transform duration-300">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                <span class="text-sm font-medium text-gray-500">Current</span>
                            </div>
                            <div class="space-y-2">
                                <p class="text-4xl font-bold text-gray-800">{{ $noSchedule ?? 'No' }}</p>
                                <p class="text-sm font-medium text-gray-600">Active Schedule</p>
                            </div>
                        </div>
                        <div class="h-1 w-full bg-blue-100"></div>
                    </div>
                </div>
            </div>

            <!-- Recent Attendance and Quick Actions -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-12">
                <!-- Recent Attendance -->
                <div class="lg:col-span-2 bg-white rounded-xl shadow-md border border-brand-100 overflow-hidden">
                    <div class="flex justify-between items-center px-6 py-4 bg-white border-b border-brand-100">
                        <div class="flex items-center space-x-2">
                            <svg class="w-5 h-5 text-brand-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <h2 class="text-lg font-semibold text-gray-800">Recent Attendance</h2>
                        </div>
                        <a href="{{ route('attendance.index') }}" 
                           class="inline-flex items-center px-3 py-1.5 bg-brand-50 text-brand-300 rounded-lg hover:bg-brand-100 transition-colors duration-200 text-sm font-medium">
                            View All
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="bg-gray-50 text-left text-sm font-medium text-gray-500">
                                    <th class="px-6 py-3">Time</th>
                                    <th class="px-6 py-3">Student</th>
                                    <th class="px-6 py-3">Type</th>
                                    <th class="px-6 py-3">Schedule</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($recentAttendance ?? [] as $record)
                                <tr class="group hover:bg-gray-50 transition-colors duration-200">
                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        <div class="flex items-center space-x-2">
                                            <span>{{ $record->time }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center space-x-3">
                                            <span class="h-8 w-8 rounded-full bg-brand-100 text-brand-300 flex items-center justify-center font-medium text-sm">
                                                {{ strtoupper(substr($record->student_name, 0, 2)) }}
                                            </span>
                                            <span class="text-sm font-medium text-gray-700">{{ $record->student_name }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $record->type == 'Time In' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                            {{ $record->type }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $record->schedule }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                                        <div class="flex flex-col items-center justify-center space-y-2">
                                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            <span class="text-sm">No recent attendance records found</span>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white rounded-xl shadow-md border border-brand-100 overflow-hidden">
                    <div class="px-6 py-4 bg-white border-b border-brand-100">
                        <div class="flex items-center space-x-2">
                            <svg class="w-5 h-5 text-brand-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                            <h2 class="text-lg font-semibold text-gray-800">Quick Actions</h2>
                        </div>
                    </div>
                    <div class="p-6 space-y-4">
                        <a href="{{ route('dashboard.scan-attendance') }}" 
                           class="group flex items-center p-4 bg-brand-300 text-white rounded-xl hover:bg-brand-200 transition-all duration-200 transform hover:translate-y-[-2px]">
                            <div class="p-2 bg-white/10 rounded-lg mr-4 group-hover:scale-110 transition-transform duration-200">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-medium mb-1">Scan Attendance</h3>
                                <p class="text-sm text-white/80">Quickly record attendance via QR code</p>
                            </div>
                            <svg class="w-6 h-6 ml-auto opacity-0 group-hover:opacity-100 transition-opacity duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                        
                        <!-- Modified Download Report button -->
                        <button @click="showReportModal = true" 
                           class="w-full group flex items-center p-4 bg-gray-50 text-gray-700 rounded-xl hover:bg-gray-100 transition-all duration-200 transform hover:translate-y-[-2px]">
                            <div class="p-2 bg-white rounded-lg mr-4 shadow-sm group-hover:scale-110 transition-transform duration-200">
                                <svg class="w-6 h-6 text-brand-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-medium mb-1">Download Report</h3>
                                <p class="text-sm text-gray-500">Export attendance data</p>
                            </div>
                            <svg class="w-6 h-6 ml-auto text-gray-400 opacity-0 group-hover:opacity-100 transition-opacity duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </button>
                        
                        <a href="{{ route('students.index') }}" 
                           class="group flex items-center p-4 bg-gray-50 text-gray-700 rounded-xl hover:bg-gray-100 transition-all duration-200 transform hover:translate-y-[-2px]">
                            <div class="p-2 bg-white rounded-lg mr-4 shadow-sm group-hover:scale-110 transition-transform duration-200">
                                <svg class="w-6 h-6 text-brand-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-medium mb-1">Manage Students</h3>
                                <p class="text-sm text-gray-500">View and edit student records</p>
                            </div>
                            <svg class="w-6 h-6 ml-auto text-gray-400 opacity-0 group-hover:opacity-100 transition-opacity duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Hide scrollbar for Chrome, Safari and Opera */
.scrollbar-hide::-webkit-scrollbar {
    display: none;
}

/* Hide scrollbar for IE, Edge and Firefox */
.scrollbar-hide {
    -ms-overflow-style: none;  /* IE and Edge */
    scrollbar-width: none;  /* Firefox */
}

/* Add smooth scrolling */
.scrollbar-hide {
    scroll-behavior: smooth;
}
</style>
@endsection
