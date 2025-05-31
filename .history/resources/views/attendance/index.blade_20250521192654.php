@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50" style="padding-top:0;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" style="margin-top:0;">
        <div class="bg-white rounded-lg shadow">
            <!-- Header with Action Buttons -->
            <div class="px-6 py-2 border-b border-gray-200 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between" style="margin-top:0;">
                <h1 class="text-2xl font-bold text-gray-900" style="margin-top:0;">Attendance Records</h1>
                <div class="flex flex-col gap-2 w-full sm:flex-row sm:gap-3 sm:w-auto sm:ml-4">
                    <a href="{{ route('dashboard.scan-attendance') }}" class="inline-flex items-center justify-center px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded-md transition-colors duration-200 w-full sm:w-auto">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path>
                        </svg>
                        Scan QR Code
                    </a>
                    <a href="{{ route('attendance.downloadExcel', request()->all()) }}" class="inline-flex items-center justify-center px-4 py-2 bg-emerald-500 hover:bg-emerald-600 text-white rounded-md transition-colors duration-200 w-full sm:w-auto">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Download Excel
                    </a>
                    <a href="{{ route('attendance.downloadReport', request()->all()) }}" class="inline-flex items-center justify-center px-4 py-2 bg-orange-500 hover:bg-orange-600 text-white rounded-md transition-colors duration-200 w-full sm:w-auto">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                        </svg>
                        Download Report
                    </a>
                </div>
            </div>

            <!-- Filters -->
            <div class="px-6 py-4 border-b border-gray-200">
                <form action="{{ route('attendance.index') }}" method="GET">
                    <div class="flex flex-col md:flex-row gap-4">
                        <!-- Left Side - Search -->
                        <div class="w-full md:w-96">
                            <div class="flex items-center gap-2">
                                <div class="relative flex-1">
                                    <input type="text" id="search" name="search" value="{{ request('search') }}" 
                                        class="w-full px-3 py-2 pr-10 border border-gray-300 rounded-md focus:ring-brand-500 focus:border-brand-500" 
                                        placeholder="Search by name or ID">
                                    <button type="submit" class="absolute inset-y-0 right-0 px-3 flex items-center">
                                        <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                        </svg>
                                    </button>
                                </div>
                                @if(request('search'))
                                    <a href="{{ route('attendance.index') }}" class="px-3 py-2 bg-orange-200 hover:bg-orange-300 text-orange-600 rounded-md transition-colors duration-200">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </a>
                                @endif
                            </div>
                        </div>

                        <!-- Right Side - Filters -->
                        <div class="flex-1">
                            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                                <div>
                                    <label for="date" class="block text-xs font-medium text-gray-700 mb-1">Date</label>
                                    <input type="date" id="date" name="date" value="{{ request('date') }}" 
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-brand-500 focus:border-brand-500" 
                                        placeholder="dd/mm/yyyy">
                                </div>

                                <div>
                                    <select id="schedule_id" name="schedule_id" 
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-brand-500 focus:border-brand-500">
                                        <option value="">All Schedules</option>
                                        @foreach($schedules as $schedule)
                                            <option value="{{ $schedule->id }}" {{ request('schedule_id') == $schedule->id ? 'selected' : '' }}>
                                                {{ $schedule->subject }} {{ !$schedule->is_active ? '(Inactive)' : '' }} {{ $schedule->trashed() ? '(Deleted)' : '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <select id="course" name="course" 
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-brand-500 focus:border-brand-500">
                                        <option value="">All Courses</option>
                                        @foreach($courses as $course)
                                            <option value="{{ $course }}" {{ request('course') == $course ? 'selected' : '' }}>
                                                {{ $course }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <input type="number" id="year" name="year" value="{{ request('year') }}"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-brand-500 focus:border-brand-500"
                                        placeholder="Year Level"
                                        min="1" max="5">
                                </div>

                                <div>
                                    <input type="number" id="section" name="section" value="{{ request('section') }}"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-brand-500 focus:border-brand-500"
                                        placeholder="Section"
                                        min="1" max="10">
                                </div>

                                <div>
                                    <select id="time_type" name="time_type" 
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-brand-500 focus:border-brand-500">
                                        <option value="">All Records</option>
                                        <option value="time_in" {{ request('time_type') == 'time_in' ? 'selected' : '' }}>Time In</option>
                                        <option value="time_out" {{ request('time_type') == 'time_out' ? 'selected' : '' }}>Time Out</option>
                                        <option value="both" {{ request('time_type') == 'both' ? 'selected' : '' }}>Both</option>
                                    </select>
                                </div>

                                <div class="flex items-center gap-2">
                                    <button type="submit" class="px-4 py-2 bg-orange-500 hover:bg-orange-600 text-white rounded-md transition-colors duration-200">
                                        Filter
                                    </button>

                                    @if(request()->anyFilled(['date', 'schedule_id', 'course', 'year', 'section', 'time_type']))
                                        <a href="{{ route('attendance.index') }}" class="px-3 py-2 bg-orange-200 hover:bg-orange-300 text-orange-600 rounded-md transition-colors duration-200">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Attendance Records Table -->
            <div class="bg-white rounded-lg shadow-sm overflow-hidden mt-4">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                                <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Date</th>
                                <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Student ID</th>
                                <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Name</th>
                                <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Course</th>
                                <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Year & Section</th>
                                <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Schedule</th>
                                <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Time In</th>
                                <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Time Out</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($records as $record)
                            <tr class="hover:bg-gray-50">
                                    <td class="px-4 sm:px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $record->date->format('Y-m-d') }}
                                </td>
                                    <td class="px-4 sm:px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $record->student->student_id }}
                                </td>
                                    <td class="px-4 sm:px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $record->student->first_name }} {{ $record->student->last_name }}
                                </td>
                                    <td class="px-4 sm:px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $record->student->course }}
                                </td>
                                    <td class="px-4 sm:px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $record->student->year }} - {{ $record->student->section }}
                                </td>
                                    <td class="px-4 sm:px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $record->schedule ? $record->schedule->subject . ($record->schedule->trashed() ? ' (Deleted)' : '') : 'N/A' }}
                                </td>
                                @if(!request('time_type') || request('time_type') === 'time_in')
                                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $record->time_in ? \Carbon\Carbon::parse($record->time_in)->format('H:i:s') : '-' }}
                                    </td>
                                @endif
                                @if(!request('time_type') || request('time_type') === 'time_out')
                                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $record->time_out ? \Carbon\Carbon::parse($record->time_out)->format('H:i:s') : '-' }}
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                    <td colspan="8" class="px-4 sm:px-6 py-4 text-center text-sm text-gray-500">
                                    No attendance records found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                </div>
            </div>

            <!-- Pagination -->
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $records->links() }}
            </div>
        </div>
    </div>
</div>
@endsection 