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
        @if(app()->environment('local'))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <link rel="stylesheet" href="{{ asset('build/assets/app-7VXa1VhL.css') }}">
            <script src="{{ asset('build/assets/app-BYAx5-nD.js') }}" defer></script>
        @endif

        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

        <!-- SweetAlert2 -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}" />
    </head>
    <body class="font-sans antialiased bg-gray-100">
        <div class="min-h-screen">
            @auth
                <nav x-data="{ open: false }" class="bg-white border-b border-gray-100 sticky top-0 z-50">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="flex justify-between h-16">
                            <!-- Logo and Brand -->
                            <div class="flex items-center">
                                <div class="shrink-0 flex items-center">
                                    <a href="{{ route('dashboard') }}" class="text-xl font-bold text-gray-900 hover:text-gray-700 transition-colors duration-150">
                                        Attendance System
                                    </a>
                                </div>
                            </div>

                            <!-- Desktop Navigation -->
                            <div class="hidden md:flex md:items-center md:space-x-4">
                                    <a href="{{ route('dashboard') }}" 
                                   class="inline-flex items-center px-3 py-2 border-b-2 {{ request()->routeIs('dashboard') ? 'border-orange-500 text-orange-500' : 'border-transparent text-gray-500 hover:text-orange-500 hover:border-orange-400' }} text-sm font-medium leading-5 focus:outline-none transition duration-150 ease-in-out">
                                        Dashboard
                                    </a>
                                    <a href="{{ route('students.index') }}" 
                                   class="inline-flex items-center px-3 py-2 border-b-2 {{ request()->routeIs('students.*') ? 'border-orange-500 text-orange-500' : 'border-transparent text-gray-500 hover:text-orange-500 hover:border-orange-400' }} text-sm font-medium leading-5 focus:outline-none transition duration-150 ease-in-out">
                                        Students
                                    </a>
                                    <a href="{{ route('schedules.index') }}" 
                                   class="inline-flex items-center px-3 py-2 border-b-2 {{ request()->routeIs('schedules.*') ? 'border-orange-500 text-orange-500' : 'border-transparent text-gray-500 hover:text-orange-500 hover:border-orange-400' }} text-sm font-medium leading-5 focus:outline-none transition duration-150 ease-in-out">
                                        Schedules
                                    </a>
                                    <a href="{{ route('attendance.index') }}" 
                                   class="inline-flex items-center px-3 py-2 border-b-2 {{ request()->routeIs('attendance.*') ? 'border-orange-500 text-orange-500' : 'border-transparent text-gray-500 hover:text-orange-500 hover:border-orange-400' }} text-sm font-medium leading-5 focus:outline-none transition duration-150 ease-in-out">
                                        Attendance
                                    </a>
                            </div>

                            <!-- Mobile menu button -->
                            <div class="flex items-center md:hidden">
                                <button @click="open = !open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                        <path :class="{'hidden': open, 'inline-flex': !open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                        <path :class="{'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>

                            <!-- Desktop Logout Button -->
                            <div class="hidden md:flex md:items-center">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Mobile Navigation Menu -->
                    <div :class="{'block': open, 'hidden': ! open}" class="hidden md:hidden">
                        <div class="pt-2 pb-3 space-y-1">
                            <a href="{{ route('dashboard') }}" class="block pl-3 pr-4 py-2 border-l-4 {{ request()->routeIs('dashboard') ? 'border-orange-500 text-orange-500' : 'border-transparent text-gray-500 hover:text-orange-500 hover:border-orange-400' }} text-base font-medium focus:outline-none transition duration-150 ease-in-out">
                                Dashboard
                            </a>
                            <a href="{{ route('students.index') }}" class="block pl-3 pr-4 py-2 border-l-4 {{ request()->routeIs('students.*') ? 'border-orange-500 text-orange-500' : 'border-transparent text-gray-500 hover:text-orange-500 hover:border-orange-400' }} text-base font-medium focus:outline-none transition duration-150 ease-in-out">
                                Students
                            </a>
                            <a href="{{ route('schedules.index') }}" class="block pl-3 pr-4 py-2 border-l-4 {{ request()->routeIs('schedules.*') ? 'border-orange-500 text-orange-500' : 'border-transparent text-gray-500 hover:text-orange-500 hover:border-orange-400' }} text-base font-medium focus:outline-none transition duration-150 ease-in-out">
                                Schedules
                            </a>
                            <a href="{{ route('attendance.index') }}" class="block pl-3 pr-4 py-2 border-l-4 {{ request()->routeIs('attendance.*') ? 'border-orange-500 text-orange-500' : 'border-transparent text-gray-500 hover:text-orange-500 hover:border-orange-400' }} text-base font-medium focus:outline-none transition duration-150 ease-in-out">
                                Attendance
                            </a>
                        </div>

                        <!-- Mobile Logout -->
                        <div class="pt-4 pb-1 border-t border-gray-200">
                            <div class="px-4">
                                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
                            </div>

                            <div class="mt-3 space-y-1">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-base text-gray-500 hover:text-gray-800 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-800 transition duration-150 ease-in-out">
                                        Logout
                                    </button>
                                </form>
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
 