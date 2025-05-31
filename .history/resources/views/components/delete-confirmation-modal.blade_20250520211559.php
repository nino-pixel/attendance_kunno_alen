@props(['title' => 'Confirm Delete', 'message' => 'Are you sure you want to delete this item?'])

<div id="deleteConfirmationModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-xl bg-white">
        <div class="flex flex-col">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-semibold text-gray-800">{{ $title }}</h3>
                <button onclick="closeDeleteModal()" class="text-gray-600 hover:text-gray-800">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <p class="text-gray-600 mb-4">{{ $message }}</p>
            <p class="text-red-600 mb-4">Please verify your identity to proceed with deletion.</p>

            <form id="deleteConfirmationForm" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" id="email" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-200 focus:border-red-300">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <input type="password" name="password" id="password" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-200 focus:border-red-300">
                </div>

                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" onclick="closeDeleteModal()"
                            class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors duration-200">
                        Cancel
                    </button>
                    <button type="submit"
                            class="px-4 py-2 text-sm font-medium text-white bg-red-600 hover:bg-red-700 rounded-lg transition-colors duration-200">
                        Confirm Delete
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
let deleteUrl = '';

function openDeleteModal(url) {
    deleteUrl = url;
    document.getElementById('deleteConfirmationForm').action = url;
    document.getElementById('deleteConfirmationModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeDeleteModal() {
    document.getElementById('deleteConfirmationModal').classList.add('hidden');
    document.body.style.overflow = 'auto';
    document.getElementById('deleteConfirmationForm').reset();
}

// Close modal when clicking outside
document.getElementById('deleteConfirmationModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeDeleteModal();
    }
});

// Handle form submission
document.getElementById('deleteConfirmationForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    formData.append('_token', '{{ csrf_token() }}');
    formData.append('_method', 'DELETE');

    console.log('Sending delete request to:', this.action);
    console.log('Form data:', Object.fromEntries(formData));

    fetch(this.action, {
        method: 'POST', // We use POST but include _method=DELETE for Laravel method spoofing
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        credentials: 'same-origin' // This ensures cookies are sent with the request
    })
    .then(response => {
        console.log('Response status:', response.status);
        console.log('Response headers:', Object.fromEntries(response.headers));
        
        if (!response.ok) {
            return response.json().then(data => {
                throw new Error(data.message || 'Network response was not ok');
            });
        }
        return response.json();
    })
    .then(data => {
        console.log('Response data:', data);
        
        if (data.success) {
            // If verification is successful, proceed with actual deletion
            const deleteForm = document.createElement('form');
            deleteForm.method = 'POST';
            deleteForm.action = this.action;
            
            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = '{{ csrf_token() }}';
            
            const methodInput = document.createElement('input');
            methodInput.type = 'hidden';
            methodInput.name = '_method';
            methodInput.value = 'DELETE';
            
            deleteForm.appendChild(csrfToken);
            deleteForm.appendChild(methodInput);
            document.body.appendChild(deleteForm);
            deleteForm.submit();
        } else {
            alert(data.message || 'Verification failed. Please check your credentials.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        if (error.message === 'Network response was not ok') {
            alert('Verification failed. Please check your credentials and try again.');
        } else {
            alert('An error occurred: ' + error.message);
        }
    });
});
</script> 
</script> 