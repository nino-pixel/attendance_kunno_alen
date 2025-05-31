@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Create Schedule</h5>
                </div>
                <div class="card-body">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('schedules.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="subject" class="form-label">Subject</label>
                            <input type="text" class="form-control @error('subject') is-invalid @enderror" 
                                   id="subject" name="subject" value="{{ old('subject') }}" required>
                            @error('subject')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Day Selection</label>
                            <div class="form-check mb-2">
                                <input type="radio" class="form-check-input" id="day_type_current" name="day_type" value="current" {{ old('day_type', (!old('specific_date') ? 'current' : '')) == 'current' ? 'checked' : '' }}>
                                <label class="form-check-label" for="day_type_current">Use Current Day ({{ ucfirst($currentDay) }})</label>
                            </div>
                            <div class="form-check mb-2">
                                <input type="radio" class="form-check-input" id="day_type_specific" name="day_type" value="specific" {{ old('day_type', (old('specific_date') ? 'specific' : '')) == 'specific' ? 'checked' : '' }}>
                                <label class="form-check-label" for="day_type_specific">Select Specific Date</label>
                            </div>
                            <input type="date" class="form-control mt-2" id="specific_date" name="specific_date" value="{{ old('specific_date') }}" @if(old('day_type', (old('specific_date') ? 'specific' : 'current')) == 'specific') style="display:block;" @else style="display:none;" @endif>
                            <input type="hidden" id="day" name="day" value="{{ old('day', $currentDay) }}">
                            @error('day')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div id="selected-day" class="mt-2 text-sm text-gray-600"></div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="time_in_start" class="form-label">Time In Start</label>
                                    <input type="time" class="form-control @error('time_in_start') is-invalid @enderror" 
                                           id="time_in_start" name="time_in_start" value="{{ old('time_in_start') }}" required>
                                    @error('time_in_start')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="time_in_end" class="form-label">Time In End</label>
                                    <input type="time" class="form-control @error('time_in_end') is-invalid @enderror" 
                                           id="time_in_end" name="time_in_end" value="{{ old('time_in_end') }}" required>
                                    @error('time_in_end')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="time_out_start" class="form-label">Time Out Start</label>
                                    <input type="time" class="form-control @error('time_out_start') is-invalid @enderror" 
                                           id="time_out_start" name="time_out_start" value="{{ old('time_out_start') }}" required>
                                    @error('time_out_start')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="time_out_end" class="form-label">Time Out End</label>
                                    <input type="time" class="form-control @error('time_out_end') is-invalid @enderror" 
                                           id="time_out_end" name="time_out_end" value="{{ old('time_out_end') }}" required>
                                    @error('time_out_end')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input @error('is_active') is-invalid @enderror" 
                                       id="is_active" name="is_active" {{ old('is_active', true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">Active Schedule</label>
                                @error('is_active')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">Create Schedule</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dayTypeCurrent = document.getElementById('day_type_current');
    const dayTypeSpecific = document.getElementById('day_type_specific');
    const specificDate = document.getElementById('specific_date');
    const dayInput = document.getElementById('day');
    const selectedDayDiv = document.getElementById('selected-day');
    const currentDay = '{{ $currentDay }}';

    function getDayName(dateString) {
        if (!dateString) return '';
        const days = ['sunday','monday','tuesday','wednesday','thursday','friday','saturday'];
        const d = new Date(dateString);
        return days[d.getDay()];
    }

    function updateDaySelection() {
        if (dayTypeSpecific.checked) {
            specificDate.style.display = '';
            if (specificDate.value) {
                const dayName = getDayName(specificDate.value);
                dayInput.value = dayName;
                selectedDayDiv.textContent = `Selected Day: ${dayName.charAt(0).toUpperCase() + dayName.slice(1)}`;
            } else {
                dayInput.value = '';
                selectedDayDiv.textContent = '';
            }
        } else {
            specificDate.style.display = 'none';
            dayInput.value = currentDay;
            selectedDayDiv.textContent = `Selected Day: ${currentDay.charAt(0).toUpperCase() + currentDay.slice(1)}`;
        }
    }
    dayTypeCurrent.addEventListener('change', updateDaySelection);
    dayTypeSpecific.addEventListener('change', updateDaySelection);
    specificDate.addEventListener('change', updateDaySelection);
    updateDaySelection();
});
</script>

@endsection 