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
                            <label for="day" class="form-label">Day</label>
                            <select class="form-select @error('day') is-invalid @enderror" id="day" name="day" required>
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
    const daySelect = document.getElementById('day');
    const selectedDayDiv = document.getElementById('selected-day');
    function updateSelectedDay() {
        const value = daySelect.value;
        selectedDayDiv.textContent = value ? `Selected Day: ${value.charAt(0).toUpperCase() + value.slice(1)}` : '';
    }
    daySelect.addEventListener('change', updateSelectedDay);
    updateSelectedDay();
});
</script>
@endpush

@endsection 