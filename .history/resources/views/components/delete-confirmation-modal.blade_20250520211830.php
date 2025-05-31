@props([
    'title' => 'Are you sure?',
    'text' => 'This action cannot be undone.',
    'confirmButtonText' => 'Yes, delete it!',
    'cancelButtonText' => 'Cancel',
    'formId' => 'delete-form'
])

<div>
    <script>
        function openDeleteModal(url) {
            Swal.fire({
                title: '{{ $title }}',
                text: '{{ $text }}',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: '{{ $confirmButtonText }}',
                cancelButtonText: '{{ $cancelButtonText }}'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Create and submit the form
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = url;
                    
                    // Add CSRF token
                    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                    const csrfInput = document.createElement('input');
                    csrfInput.type = 'hidden';
                    csrfInput.name = '_token';
                    csrfInput.value = csrfToken;
                    form.appendChild(csrfInput);
                    
                    // Add method spoofing
                    const methodInput = document.createElement('input');
                    methodInput.type = 'hidden';
                    methodInput.name = '_method';
                    methodInput.value = 'DELETE';
                    form.appendChild(methodInput);
                    
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        }

        // Keep the old function for backward compatibility
        function showDeleteConfirmation(event, formId = '{{ $formId }}') {
            event.preventDefault();
            const form = document.getElementById(formId);
            if (form) {
                openDeleteModal(form.action);
            }
        }
    </script>

    <form id="{{ $formId }}" method="POST" class="hidden">
        @csrf
        @method('DELETE')
    </form>
</div> 