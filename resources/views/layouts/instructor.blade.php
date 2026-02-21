<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Instruktur E-Course</title>
    
    <!-- Tailwind CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Additional Styles -->
    @stack('styles')
</head>
<body class="bg-gray-100 font-sans antialiased">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <x-instructor.sidebar />

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top Header -->
            <x-instructor.header />

            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto p-6">
                <!-- Page Title -->
                @hasSection('page-title')
                    <div class="mb-6">
                        <h1 class="text-2xl font-bold text-gray-900">@yield('page-title')</h1>
                        @hasSection('page-description')
                            <p class="text-gray-600 mt-1">@yield('page-description')</p>
                        @endif
                    </div>
                @endif

                <!-- Flash Messages -->
                <x-alert />

                <!-- Content -->
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Flash Messages Toast -->
    <x-flash-message />

    <!-- Additional Scripts -->
    @stack('scripts')
</body>
</html>
