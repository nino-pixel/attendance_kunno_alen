<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Attendance System</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

        <!-- SweetAlert2 -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}" />
    </head>
    <body class="font-sans antialiased bg-gray-100">
        <div class="min-h-screen">
            @auth
                <nav class="bg-white border-b border-gray-100">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="flex justify-between h-16">
                            <div class="flex">
                                <div class="shrink-0 flex items-center">
                                    <a href="{{ route('dashboard') }}" class="text-xl font-bold text-brand-300 hover:text-brand-200 transition-colors duration-150">
                                        Attendance System
                                    </a>
                                </div>
                            </div>

                            <div class="flex-1 flex justify-center">
                                <div class="hidden space-x-8 sm:-my-px sm:flex">
                                    <a href="{{ route('dashboard') }}" 
                                       class="inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs('dashboard') ? 'border-brand-300 text-brand-300' : 'border-transparent text-gray-500 hover:text-brand-200 hover:border-brand-100' }} text-sm font-medium leading-5 focus:outline-none transition duration-150 ease-in-out">
                                        Dashboard
                                    </a>
                                    <a href="{{ route('students.index') }}" 
                                       class="inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs('students.*') ? 'border-brand-300 text-brand-300' : 'border-transparent text-gray-500 hover:text-brand-200 hover:border-brand-100' }} text-sm font-medium leading-5 focus:outline-none transition duration-150 ease-in-out">
                                        Students
                                    </a>
                                    <a href="{{ route('schedules.index') }}" 
                                       class="inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs('schedules.*') ? 'border-brand-300 text-brand-300' : 'border-transparent text-gray-500 hover:text-brand-200 hover:border-brand-100' }} text-sm font-medium leading-5 focus:outline-none transition duration-150 ease-in-out">
                                        Schedules
                                    </a>
                                    <a href="{{ route('attendance.index') }}" 
                                       class="inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs('attendance.*') ? 'border-brand-300 text-brand-300' : 'border-transparent text-gray-500 hover:text-brand-200 hover:border-brand-100' }} text-sm font-medium leading-5 focus:outline-none transition duration-150 ease-in-out">
                                        Attendance
                                    </a>
                                </div>
                            </div>

                            <div class="flex items-center">
                                <!-- Profile dropdown -->
                                <div class="ml-3 relative">
                                    <x-dropdown align="right" width="48">
                                        <x-slot name="trigger">
                                            <button class="flex items-center text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none focus:text-gray-700 focus:border-gray-300 transition duration-150 ease-in-out">
                                                <div>{{ Auth::user()->name }}</div>

                                                <div class="ml-1">
                                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                                    </svg>
                                                </div>
                                            </button>
                                        </x-slot>

                                        <x-slot name="content">
                                            <x-dropdown-link :href="route('profile.edit')">
                                                {{ __('Profile') }}
                                            </x-dropdown-link>

                                            <!-- Authentication -->
                                            <form method="POST" action="{{ route('logout') }}">
                                                @csrf

                                                <x-dropdown-link :href="route('logout')"
                                                        onclick="event.preventDefault();
                                                                    this.closest('form').submit();">
                                                    {{ __('Log Out') }}
                                                </x-dropdown-link>
                                            </form>
                                        </x-slot>
                                    </x-dropdown>
                                </div>
                            </div>
                        </div>
                    </div>
                </nav>
            @endauth

            <!-- Page Heading -->
            @if (isset($header))
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <!-- Page Content -->
            <main class="py-12">
                <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    @yield('content')
                </div>
            </main>
        </div>

        @stack('scripts')

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Initialize SweetAlert2 for notifications
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true
                });

                // Function to show notifications
                function showNotification(type, message) {
                    Toast.fire({
                        icon: type,
                        title: message
                    });
                }

                // Listen for flash messages
                @if(session('success'))
                    showNotification('success', "{{ session('success') }}");
                @endif

                @if(session('error'))
                    showNotification('error', "{{ session('error') }}");
                @endif

                @if(session('warning'))
                    showNotification('warning', "{{ session('warning') }}");
                @endif

                // Intercept logout form submission
                const logoutForms = document.querySelectorAll('form[action$="/logout"]');
                logoutForms.forEach(form => {
                    form.addEventListener('submit', function(e) {
                        e.preventDefault();
                        Swal.fire({
                            title: 'Are you sure you want to log out?',
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#3085d6',
                            cancelButtonColor: '#d33',
                            confirmButtonText: 'Yes, log out',
                            cancelButtonText: 'Cancel'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                form.submit();
                            }
                        });
                    });
                });
            });
        </script>
    </body>
</html>
 