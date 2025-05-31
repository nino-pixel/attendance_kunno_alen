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
                                <input type="radio" class="form-check-input" id="day_type_current" name="day_type" value="current" {{ old('day_type', (!old('day') ? 'current' : '')) == 'current' ? 'checked' : '' }}>
                                <label class="form-check-label" for="day_type_current">Use Current Day ({{ ucfirst($currentDay) }})</label>
                            </div>
                            <div class="form-check mb-2">
                                <input type="radio" class="form-check-input" id="day_type_specific" name="day_type" value="specific" {{ old('day_type', (old('day') ? 'specific' : '')) == 'specific' ? 'checked' : '' }}>
                                <label class="form-check-label" for="day_type_specific">Select Specific Day</label>
                            </div>
                            <select class="form-select mt-2 @error('day') is-invalid @enderror" id="day" name="day" style="display:{{ old('day_type', (old('day') ? 'specific' : 'current')) == 'specific' ? '' : 'none' }};">
                                <option value="">Select Day</option>
                                <option value="monday" {{ old('day') == 'monday' ? 'selected' : '' }}>Monday</option>
                                <option value="tuesday" {{ old('day') == 'tuesday' ? 'selected' : '' }}>Tuesday</option>
                                <option value="wednesday" {{ old('day') == 'wednesday' ? 'selected' : '' }}>Wednesday</option>
                                <option value="thursday" {{ old('day') == 'thursday' ? 'selected' : '' }}>Thursday</option>
                                <option value="friday" {{ old('day') == 'friday' ? 'selected' : '' }}>Friday</option>
                                <option value="saturday" {{ old('day') == 'saturday' ? 'selected' : '' }}>Saturday</option>
                                <option value="sunday" {{ old('day') == 'sunday' ? 'selected' : '' }}>Sunday</option>
                            </select>
                            @error('day')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div id="selected-day" class="mt-2 text-sm text-gray-600"></div>
                            <input type="hidden" id="final-day" name="final_day" value="">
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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const dayTypeRadios = document.querySelectorAll('input[name="day_type"]');
    const daySelect = document.getElementById('day');
    const selectedDayDiv = document.getElementById('selected-day');
    const finalDayInput = document.getElementById('final-day');
    const currentDay = '{{ $currentDay }}';

    function updateDaySelection() {
        const selectedType = document.querySelector('input[name="day_type"]:checked').value;
        if (selectedType === 'specific') {
            daySelect.style.display = '';
            if (daySelect.value) {
                selectedDayDiv.textContent = `Selected Day: ${daySelect.value.charAt(0).toUpperCase() + daySelect.value.slice(1)}`;
                finalDayInput.value = daySelect.value;
            } else {
                selectedDayDiv.textContent = '';
                finalDayInput.value = '';
            }
        } else {
            daySelect.style.display = 'none';
            selectedDayDiv.textContent = `Selected Day: ${currentDay.charAt(0).toUpperCase() + currentDay.slice(1)}`;
            finalDayInput.value = currentDay;
        }
    }
    dayTypeRadios.forEach(radio => {
        radio.addEventListener('change', updateDaySelection);
    });
    daySelect.addEventListener('change', updateDaySelection);
    updateDaySelection();
});
</script>
@endpush

@endsection 