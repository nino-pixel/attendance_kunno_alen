@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100 py-8">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="px-6 py-4 bg-brand-50/50 border-b border-brand-100">
                <h1 class="text-xl font-semibold text-gray-800">Edit Schedule</h1>
            </div>
            
            <div class="p-6">
                <form method="POST" action="{{ route('schedules.update', $schedule) }}" class="space-y-6">
                    @csrf
                    @method('PUT')
                    
                    <div>
                        <label for="subject" class="block text-sm font-medium text-gray-700 mb-1">Event</label>
                        <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-200 focus:border-brand-300 @error('subject') border-red-300 @enderror" 
                               id="subject" name="subject" value="{{ old('subject', $schedule->subject) }}" required>
                        @error('subject')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="day" class="block text-sm font-medium text-gray-700 mb-1">Day</label>
                        <select class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-200 focus:border-brand-300 @error('day') border-red-300 @enderror" 
                                id="day" name="day" required>
                            <option value="monday" {{ old('day', $schedule->day) == 'monday' ? 'selected' : '' }}>Monday</option>
                            <option value="tuesday" {{ old('day', $schedule->day) == 'tuesday' ? 'selected' : '' }}>Tuesday</option>
                            <option value="wednesday" {{ old('day', $schedule->day) == 'wednesday' ? 'selected' : '' }}>Wednesday</option>
                            <option value="thursday" {{ old('day', $schedule->day) == 'thursday' ? 'selected' : '' }}>Thursday</option>
                            <option value="friday" {{ old('day', $schedule->day) == 'friday' ? 'selected' : '' }}>Friday</option>
                            <option value="saturday" {{ old('day', $schedule->day) == 'saturday' ? 'selected' : '' }}>Saturday</option>
                            <option value="sunday" {{ old('day', $schedule->day) == 'sunday' ? 'selected' : '' }}>Sunday</option>
                        </select>
                        @error('day')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-4">
                            <label class="block text-sm font-medium text-gray-700">Time In</label>
                            <div class="space-y-2">
                                <div>
                                    <label for="time_in_start" class="block text-xs text-gray-500 mb-1">Start</label>
                                    <input type="time" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-200 focus:border-brand-300 @error('time_in_start') border-red-300 @enderror" 
                                           id="time_in_start" name="time_in_start" 
                                           value="{{ old('time_in_start', $schedule->time_in_start) }}" required>
                                    @error('time_in_start')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label for="time_in_end" class="block text-xs text-gray-500 mb-1">End</label>
                                    <input type="time" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-200 focus:border-brand-300 @error('time_in_end') border-red-300 @enderror" 
                                           id="time_in_end" name="time_in_end" 
                                           value="{{ old('time_in_end', $schedule->time_in_end) }}" required>
                                    @error('time_in_end')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <label class="block text-sm font-medium text-gray-700">Time Out</label>
                            <div class="space-y-2">
                                <div>
                                    <label for="time_out_start" class="block text-xs text-gray-500 mb-1">Start</label>
                                    <input type="time" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-200 focus:border-brand-300 @error('time_out_start') border-red-300 @enderror" 
                                           id="time_out_start" name="time_out_start" 
                                           value="{{ old('time_out_start', $schedule->time_out_start) }}" required>
                                    @error('time_out_start')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label for="time_out_end" class="block text-xs text-gray-500 mb-1">End</label>
                                    <input type="time" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-200 focus:border-brand-300 @error('time_out_end') border-red-300 @enderror" 
                                           id="time_out_end" name="time_out_end" 
                                           value="{{ old('time_out_end', $schedule->time_out_end) }}" required>
                                    @error('time_out_end')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center">
                        <input type="checkbox" name="is_active" id="is_active" 
                               class="form-checkbox text-brand-300 focus:ring-brand-200"
                               {{ $schedule->is_active ? 'checked' : '' }}>
                        <label for="is_active" class="ml-2 text-sm text-gray-700">Active Schedule</label>
                    </div>

                    <div class="flex justify-end gap-3 pt-6">
                        <a href="{{ route('schedules.index') }}" 
                           class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors duration-200">
                            Cancel
                        </a>
                        <button type="submit" 
                                class="px-4 py-2 text-sm font-medium text-white bg-brand-300 hover:bg-brand-200 rounded-lg transition-colors duration-200">
                            Update Schedule
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection 