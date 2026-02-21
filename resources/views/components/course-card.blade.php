@props(['course'])

<div class="bg-white rounded-xl shadow-sm hover:shadow-lg transition-shadow overflow-hidden group">
    <!-- Thumbnail -->
    <div class="relative aspect-video overflow-hidden">
        <img src="{{ $course->thumbnail_url }}" alt="{{ $course->title }}" 
            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
        
        @if($course->has_discount)
        <div class="absolute top-3 left-3 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded">
            -{{ $course->discount_percentage }}%
        </div>
        @endif
        
        @if($course->is_featured)
        <div class="absolute top-3 right-3 bg-yellow-500 text-white text-xs font-bold px-2 py-1 rounded">
            Featured
        </div>
        @endif
    </div>
    
    <!-- Content -->
    <div class="p-4">
        <!-- Category -->
        <div class="mb-2">
            <span class="text-xs font-medium text-blue-600 bg-blue-50 px-2 py-1 rounded">
                {{ $course->category->name }}
            </span>
        </div>
        
        <!-- Title -->
        <h3 class="font-semibold text-gray-900 mb-2 line-clamp-2 group-hover:text-blue-600 transition">
            <a href="{{ route('courses.show', $course) }}">
                {{ $course->title }}
            </a>
        </h3>
        
        <!-- Instructor -->
        <div class="flex items-center mb-3">
            <img src="{{ $course->instructor->avatar_url }}" alt="{{ $course->instructor->name }}" 
                class="w-6 h-6 rounded-full mr-2">
            <span class="text-sm text-gray-600">{{ $course->instructor->name }}</span>
        </div>
        
        <!-- Stats -->
        <div class="flex items-center text-sm text-gray-500 mb-3 space-x-4">
            <span class="flex items-center">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                {{ $course->duration_hours }} jam
            </span>
            <span class="flex items-center">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
                {{ $course->enrolled_count }} peserta
            </span>
        </div>
        
        <!-- Price -->
        <div class="flex items-center justify-between pt-3 border-t">
            <div>
                @if($course->has_discount)
                    <span class="text-gray-400 line-through text-sm">{{ $course->formatted_price }}</span>
                    <span class="text-lg font-bold text-blue-600 ml-1">{{ $course->formatted_effective_price }}</span>
                @else
                    <span class="text-lg font-bold text-blue-600">{{ $course->formatted_price }}</span>
                @endif
            </div>
            <a href="{{ route('courses.show', $course) }}" 
                class="text-blue-600 hover:text-blue-700 font-medium text-sm">
                Lihat Detail →
            </a>
        </div>
    </div>
</div>
