@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100 py-8">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="px-6 py-4 bg-brand-50/50 border-b border-brand-100">
                <div class="flex justify-between items-center">
                    <h1 class="text-xl font-semibold text-gray-800">Attendance Details</h1>
                    <div class="flex gap-2">
                        <a href="{{ route('attendances.edit', $attendance) }}" 
                           class="px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg transition-colors duration-200">
                            Edit
                        </a>
                        <button onclick="openDeleteModal('{{ route('attendances.destroy', $attendance) }}')"
                                class="px-4 py-2 text-sm font-medium text-white bg-red-600 hover:bg-red-700 rounded-lg transition-colors duration-200">
                            Delete
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="p-6">
                <dl class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Student</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $attendance->student->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Status</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $attendance->status }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Time In</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $attendance->time_in }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Time Out</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $attendance->time_out }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Created At</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $attendance->created_at }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Updated At</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $attendance->updated_at }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<x-delete-confirmation-modal 
    title="Delete Attendance Record"
    message="Are you sure you want to delete this attendance record? This action cannot be undone."
/>

@endsection 