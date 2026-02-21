<aside class="fixed inset-y-0 left-0 w-64 bg-indigo-900 text-white z-40 transform transition-transform duration-300 lg:translate-x-0"
    :class="{ '-translate-x-full': !sidebarOpen }" x-show="true">
    
    <!-- Logo -->
    <div class="flex items-center justify-center h-16 border-b border-indigo-800">
        <a href="{{ route('instructor.dashboard') }}" class="flex items-center space-x-2">
            <div class="w-8 h-8 bg-white rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
            </div>
            <span class="text-lg font-bold">Instruktur</span>
        </a>
    </div>

    <!-- Navigation -->
    <nav class="mt-6 px-4">
        <div class="space-y-1">
            <a href="{{ route('instructor.dashboard') }}" 
                class="flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('instructor.dashboard') ? 'bg-indigo-700 text-white' : 'text-indigo-200 hover:bg-indigo-800' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                Dashboard
            </a>

            <a href="{{ route('instructor.courses.index') }}" 
                class="flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('instructor.courses.*') ? 'bg-indigo-700 text-white' : 'text-indigo-200 hover:bg-indigo-800' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
                Course Saya
            </a>

            <p class="px-4 py-2 text-xs font-semibold text-indigo-400 uppercase tracking-wider mt-6">Manajemen</p>

            <a href="{{ route('instructor.courses.index') }}?status=draft" 
                class="flex items-center px-4 py-3 rounded-lg text-indigo-200 hover:bg-indigo-800 transition">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Draft Course
            </a>

            <a href="{{ route('instructor.courses.index') }}?status=published" 
                class="flex items-center px-4 py-3 rounded-lg text-indigo-200 hover:bg-indigo-800 transition">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Published
            </a>
        </div>

        <!-- Divider -->
        <div class="my-6 border-t border-indigo-800"></div>

        <!-- Other Links -->
        <div class="space-y-1">
            <a href="{{ route('profile.edit') }}" 
                class="flex items-center px-4 py-3 rounded-lg text-indigo-200 hover:bg-indigo-800 transition">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                Profil Saya
            </a>

            <a href="{{ route('home') }}" 
                class="flex items-center px-4 py-3 rounded-lg text-indigo-200 hover:bg-indigo-800 transition">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                </svg>
                Lihat Website
            </a>
        </div>
    </nav>
</aside>
