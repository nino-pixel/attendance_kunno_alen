@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100" style="padding-top: 0;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" style="margin-top: 0;">
        <!-- Header Section -->
        <div class="flex justify-between items-center mb-2 mt-0">
            <h1 class="text-2xl font-semibold text-gray-800" style="margin-top:0;">Schedules</h1>
            <button onclick="openModal()" class="inline-flex items-center px-4 py-2 bg-brand-300 hover:bg-brand-200 text-white rounded-lg transition-colors duration-200">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Add Schedule
            </button>
        </div>

        <!-- Bulk Actions -->
        <div class="flex items-center space-x-2">
            <div class="flex items-center">
                <input type="checkbox" id="select-all" class="rounded border-gray-300 text-orange-500 shadow-sm focus:border-orange-300 focus:ring focus:ring-orange-200 focus:ring-opacity-50">
                <label for="select-all" class="ml-2 text-sm text-gray-600">Select All</label>
            </div>
            <div class="flex items-center space-x-2">
                <form id="bulk-action-form" action="{{ route('schedules.bulk-status') }}" method="POST" class="inline">
                    @csrf
                    <input type="hidden" name="schedule_ids" id="schedule-ids">
                    <input type="hidden" name="action" id="bulk-action">
                    <button type="button" id="activate-btn" onclick="submitBulkAction('activate')" 
                            class="px-3 py-1 text-sm text-gray-400 cursor-not-allowed transition-colors duration-200" disabled>
                        Activate Selected
                    </button>
                    <button type="button" id="inactivate-btn" onclick="submitBulkAction('inactivate')" 
                            class="px-3 py-1 text-sm text-gray-400 cursor-not-allowed transition-colors duration-200" disabled>
                        Inactivate Selected
                    </button>
                </form>
                <button type="button" id="delete-btn" onclick="confirmDeleteSelected()" 
                        class="px-3 py-1 text-sm text-gray-400 cursor-not-allowed transition-colors duration-200" disabled>
                    Delete Selected
                </button>
            </div>
        </div>
        <!-- Schedules Table -->
        <div class="overflow-x-auto rounded-lg shadow">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subject</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Day</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Time In</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Time Out</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($schedules as $schedule)
                    <tr class="hover:bg-gray-50 {{ !$schedule->is_active ? 'opacity-60 bg-gray-50' : '' }}">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            <div class="flex items-center">
                                <input type="checkbox" name="schedule_ids[]" value="{{ $schedule->id }}" class="schedule-checkbox mr-2">
                                {{ $schedule->subject }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            <span class="capitalize">{{ $schedule->day }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $schedule->time_in_start }} - {{ $schedule->time_in_end }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $schedule->time_out_start }} - {{ $schedule->time_out_end }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <div class="flex justify-end gap-2">
                                <button type="button" onclick="openEditModal({{ $schedule->id }})" 
                                        class="inline-flex items-center px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded transition-colors duration-200">
                                    Edit
                                </button>
                                <button type="button" onclick="openDeleteModal('{{ route('schedules.destroy', $schedule) }}')"
                                        class="inline-flex items-center px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white text-xs font-medium rounded transition-colors duration-200">
                                    Delete
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">No schedules found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Schedule Modal -->
<div id="scheduleModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-xl bg-white">
        <div class="flex flex-col">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-semibold text-gray-800">Add Schedule</h3>
                <button onclick="closeModal()" class="text-gray-600 hover:text-gray-800">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <form action="{{ route('schedules.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="subject" class="block text-sm font-medium text-gray-700 mb-1">Event</label>
                    <input type="text" name="subject" id="subject" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-200 focus:border-brand-300">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Day</label>
                    <div class="flex gap-4 items-center mb-2">
                        <label class="inline-flex items-center">
                            <input type="radio" name="day_type" value="current" checked
                                   class="form-radio text-brand-300 focus:ring-brand-200">
                            <span class="ml-2">Current Day</span>
                        </label>
                        <label class="inline-flex items-center">
                            <input type="radio" name="day_type" value="specific"
                                   class="form-radio text-brand-300 focus:ring-brand-200">
                            <span class="ml-2">Specific Day</span>
                        </label>
                    </div>
                    <div id="day-select-wrapper" style="display:none;">
                        <input type="date" id="specific-date" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-200 focus:border-brand-300 mb-2">
                        <input type="hidden" id="day-hidden" name="day">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Time In</label>
                        <div class="space-y-2">
                            <input type="time" name="time_in_start" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-200 focus:border-brand-300">
                            <input type="time" name="time_in_end" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-200 focus:border-brand-300">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Time Out</label>
                        <div class="space-y-2">
                            <input type="time" name="time_out_start" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-200 focus:border-brand-300">
                            <input type="time" name="time_out_end" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-200 focus:border-brand-300">
                        </div>
                    </div>
                </div>

                <div class="flex items-center">
                    <input type="checkbox" name="is_active" id="is_active"
                           class="form-checkbox text-brand-300 focus:ring-brand-200">
                    <label for="is_active" class="ml-2 text-sm text-gray-700">Active Schedule</label>
                </div>

                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" onclick="closeModal()"
                            class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors duration-200">
                        Cancel
                    </button>
                    <button type="submit"
                            class="px-4 py-2 text-sm font-medium text-white bg-brand-300 hover:bg-brand-200 rounded-lg transition-colors duration-200">
                        Create Schedule
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Schedule Modal -->
<div id="editScheduleModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-xl bg-white">
        <div class="flex flex-col">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-semibold text-gray-800">Edit Schedule</h3>
                <button onclick="closeEditModal()" class="text-gray-600 hover:text-gray-800">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <form id="editScheduleForm" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label for="edit_subject" class="block text-sm font-medium text-gray-700 mb-1">Event</label>
                    <input type="text" name="subject" id="edit_subject" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-200 focus:border-brand-300">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Day</label>
                    <select name="day" id="edit_day" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-200 focus:border-brand-300">
                        <option value="monday">Monday</option>
                        <option value="tuesday">Tuesday</option>
                        <option value="wednesday">Wednesday</option>
                        <option value="thursday">Thursday</option>
                        <option value="friday">Friday</option>
                        <option value="saturday">Saturday</option>
                        <option value="sunday">Sunday</option>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Time In</label>
                        <div class="space-y-2">
                            <input type="time" name="time_in_start" id="edit_time_in_start" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-200 focus:border-brand-300">
                            <input type="time" name="time_in_end" id="edit_time_in_end" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-200 focus:border-brand-300">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Time Out</label>
                        <div class="space-y-2">
                            <input type="time" name="time_out_start" id="edit_time_out_start" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-200 focus:border-brand-300">
                            <input type="time" name="time_out_end" id="edit_time_out_end" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-200 focus:border-brand-300">
                        </div>
                    </div>
                </div>

                <div class="flex items-center">
                    <input type="checkbox" name="is_active" id="edit_is_active"
                           class="form-checkbox text-brand-300 focus:ring-brand-200">
                    <label for="edit_is_active" class="ml-2 text-sm text-gray-700">Active Schedule</label>
                </div>

                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" onclick="closeEditModal()"
                            class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors duration-200">
                        Cancel
                    </button>
                    <button type="submit"
                            class="px-4 py-2 text-sm font-medium text-white bg-brand-300 hover:bg-brand-200 rounded-lg transition-colors duration-200">
                        Update Schedule
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<x-delete-confirmation-modal 
    title="Delete Schedule"
    message="Are you sure you want to delete this schedule? This action cannot be undone."
/>

@if(session('success'))
<div class="fixed bottom-4 right-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg shadow-lg" role="alert">
    <p class="text-sm">{{ session('success') }}</p>
</div>
@endif

@if(session('error'))
<div class="fixed bottom-4 right-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg shadow-lg" role="alert">
    <p class="text-sm">{{ session('error') }}</p>
</div>
@endif

<script>
function openModal() {
    document.getElementById('scheduleModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeModal() {
    document.getElementById('scheduleModal').classList.add('hidden');
    document.body.style.overflow = 'auto';
}

// Close modal when clicking outside
document.getElementById('scheduleModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeModal();
    }
});

// Add logic for enabling/disabling and showing/hiding day select
(function() {
    const dayTypeRadios = document.querySelectorAll('input[name="day_type"]');
    const daySelectWrapper = document.getElementById('day-select-wrapper');
    const specificDateInput = document.getElementById('specific-date');
    const dayHiddenInput = document.getElementById('day-hidden');
    function updateDaySelectState() {
        const selectedValue = document.querySelector('input[name="day_type"]:checked').value;
        if (selectedValue === 'specific') {
            daySelectWrapper.style.display = '';
            specificDateInput.required = true;
            dayHiddenInput.required = true;
        } else {
            daySelectWrapper.style.display = 'none';
            specificDateInput.required = false;
            dayHiddenInput.required = false;
            specificDateInput.value = '';
            dayHiddenInput.value = '';
        }
    }
    dayTypeRadios.forEach(radio => {
        radio.addEventListener('change', updateDaySelectState);
    });
    // Initial state
    updateDaySelectState();

    // When a date is picked, set the hidden day input to the day of week
    specificDateInput.addEventListener('change', function() {
        if (this.value) {
            const date = new Date(this.value);
            const days = ['sunday','monday','tuesday','wednesday','thursday','friday','saturday'];
            dayHiddenInput.value = days[date.getDay()];
        } else {
            dayHiddenInput.value = '';
        }
    });
})();

document.addEventListener('DOMContentLoaded', function() {
    const selectAllCheckbox = document.getElementById('select-all');
    const scheduleCheckboxes = document.querySelectorAll('input[name="schedule_ids[]"]');
    const activateBtn = document.getElementById('activate-btn');
    const inactivateBtn = document.getElementById('inactivate-btn');
    const deleteBtn = document.getElementById('delete-btn');

    function updateButtonsState() {
        const hasSelected = Array.from(scheduleCheckboxes).some(cb => cb.checked);
        
        // Update button states
        [activateBtn, inactivateBtn, deleteBtn].forEach(btn => {
            if (hasSelected) {
                btn.disabled = false;
                btn.classList.remove('text-gray-400', 'cursor-not-allowed');
                if (btn === activateBtn) {
                    btn.classList.add('text-green-600', 'hover:text-green-700');
                } else if (btn === inactivateBtn) {
                    btn.classList.add('text-yellow-600', 'hover:text-yellow-700');
                } else if (btn === deleteBtn) {
                    btn.classList.add('text-red-600', 'hover:text-red-700');
                }
            } else {
                btn.disabled = true;
                btn.classList.add('text-gray-400', 'cursor-not-allowed');
                btn.classList.remove('text-green-600', 'hover:text-green-700', 
                                   'text-yellow-600', 'hover:text-yellow-700',
                                   'text-red-600', 'hover:text-red-700');
            }
        });
    }

    selectAllCheckbox.addEventListener('change', function() {
        scheduleCheckboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
        updateButtonsState();
    });

    scheduleCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const allChecked = Array.from(scheduleCheckboxes).every(cb => cb.checked);
            selectAllCheckbox.checked = allChecked;
            updateButtonsState();
        });
    });

    // Initial state
    updateButtonsState();
});

function submitBulkAction(action) {
    const selectedIds = getSelectedIds();
    if (selectedIds.length === 0) {
        alert('Please select at least one schedule.');
        return;
    }

    document.getElementById('schedule-ids').value = JSON.stringify(selectedIds);
    document.getElementById('bulk-action').value = action;
    document.getElementById('bulk-action-form').submit();
}

function confirmDeleteSelected() {
    const selectedIds = getSelectedIds();
    if (selectedIds.length === 0) {
        alert('Please select at least one schedule.');
        return;
    }

    if (confirm('WARNING: This will permanently delete all selected schedules. This action cannot be undone. Are you sure you want to proceed?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("schedules.bulk-delete") }}';
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        
        const idsInput = document.createElement('input');
        idsInput.type = 'hidden';
        idsInput.name = 'schedule_ids';
        idsInput.value = JSON.stringify(selectedIds);
        
        form.appendChild(csrfToken);
        form.appendChild(idsInput);
        document.body.appendChild(form);
        form.submit();
    }
}

function getSelectedIds() {
    return Array.from(document.querySelectorAll('input[name="schedule_ids[]"]:checked'))
        .map(checkbox => checkbox.value);
}

function openEditModal(scheduleId) {
    // Fetch schedule data
    fetch(`/schedules/${scheduleId}/data`)
        .then(response => response.json())
        .then(schedule => {
            // Populate form fields
            document.getElementById('edit_subject').value = schedule.subject;
            document.getElementById('edit_day').value = schedule.day;
            document.getElementById('edit_time_in_start').value = schedule.time_in_start;
            document.getElementById('edit_time_in_end').value = schedule.time_in_end;
            document.getElementById('edit_time_out_start').value = schedule.time_out_start;
            document.getElementById('edit_time_out_end').value = schedule.time_out_end;
            document.getElementById('edit_is_active').checked = schedule.is_active;

            // Update form action
            document.getElementById('editScheduleForm').action = `/schedules/${scheduleId}`;

            // Show modal
            document.getElementById('editScheduleModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        })
        .catch(error => {
            console.error('Error fetching schedule data:', error);
            alert('Error loading schedule data. Please try again.');
        });
}

function closeEditModal() {
    document.getElementById('editScheduleModal').classList.add('hidden');
    document.body.style.overflow = 'auto';
}

// Close edit modal when clicking outside
document.getElementById('editScheduleModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeEditModal();
    }
});

// Update the edit button in the table to use the modal
document.querySelectorAll('.edit-schedule-btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        const scheduleId = this.getAttribute('data-schedule-id');
        openEditModal(scheduleId);
    });
});

document.getElementById('select-all').addEventListener('change', function() {
    var checkboxes = document.querySelectorAll('.schedule-checkbox');
    checkboxes.forEach(function(checkbox) {
        checkbox.checked = document.getElementById('select-all').checked;
    });
});

function submitBulkDelete() {
    var selectedIds = [];
    document.querySelectorAll('.schedule-checkbox:checked').forEach(function(checkbox) {
        if (checkbox.id !== 'select-all') {
            selectedIds.push(checkbox.value);
        }
    });
    document.getElementById('bulk-delete-ids').value = JSON.stringify(selectedIds);
    document.getElementById('bulk-delete-form').submit();
}

function openDeleteModal(deleteUrl) {
    if (confirm('Are you sure you want to delete this schedule? This action cannot be undone.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = deleteUrl;
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'DELETE';
        
        form.appendChild(csrfToken);
        form.appendChild(methodInput);
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endsection 