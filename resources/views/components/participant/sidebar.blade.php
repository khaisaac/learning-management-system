<aside class="fixed inset-y-0 left-0 w-64 bg-teal-800 text-white z-40 transform transition-transform duration-300 lg:translate-x-0"
    :class="{ '-translate-x-full': !sidebarOpen }" x-show="true">
    
    <!-- Logo -->
    <div class="flex items-center justify-center h-16 border-b border-teal-700">
        <a href="{{ route('participant.dashboard') }}" class="flex items-center space-x-2">
            <div class="w-8 h-8 bg-white rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
            </div>
            <span class="text-lg font-bold">VeriCourse</span>
        </a>
    </div>

    <!-- Navigation -->
    <nav class="mt-6 px-4">
        <div class="space-y-1">
            <a href="{{ route('participant.dashboard') }}" 
                class="flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('participant.dashboard') ? 'bg-teal-700 text-white' : 'text-teal-200 hover:bg-teal-700' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                Dashboard
            </a>

            <a href="{{ route('participant.courses.index') }}" 
                class="flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('participant.courses.*') ? 'bg-teal-700 text-white' : 'text-teal-200 hover:bg-teal-700' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
                Course Saya
            </a>

            <a href="{{ route('participant.certificates.index') }}" 
                class="flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('participant.certificates.*') ? 'bg-teal-700 text-white' : 'text-teal-200 hover:bg-teal-700' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                </svg>
                Sertifikat
            </a>

            <a href="{{ route('participant.transactions.index') }}" 
                class="flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('participant.transactions.*') ? 'bg-teal-700 text-white' : 'text-teal-200 hover:bg-teal-700' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                </svg>
                Riwayat Transaksi
            </a>
        </div>

        <!-- Divider -->
        <div class="my-6 border-t border-teal-700"></div>

        <!-- Explore -->
        <p class="px-4 py-2 text-xs font-semibold text-teal-400 uppercase tracking-wider">Jelajahi</p>
        
        <div class="space-y-1">
            <a href="{{ route('courses.index') }}" 
                class="flex items-center px-4 py-3 rounded-lg text-teal-200 hover:bg-teal-700 transition">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                Katalog Course
            </a>
        </div>

        <!-- Divider -->
        <div class="my-6 border-t border-teal-700"></div>

        <!-- Settings -->
        <div class="space-y-1">
            <a href="{{ route('profile.edit') }}" 
                class="flex items-center px-4 py-3 rounded-lg text-teal-200 hover:bg-teal-700 transition">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                Profil Saya
            </a>

            <a href="{{ route('home') }}" 
                class="flex items-center px-4 py-3 rounded-lg text-teal-200 hover:bg-teal-700 transition">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                </svg>
                Lihat Website
            </a>
        </div>
    </nav>
</aside>
