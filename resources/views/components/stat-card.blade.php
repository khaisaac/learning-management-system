@props([
    'value',
    'label',
    'icon' => null,
    'color' => 'blue',
    'trend' => null,
    'trendUp' => true,
])

@php
$colors = [
    'blue' => 'bg-blue-500',
    'green' => 'bg-green-500',
    'yellow' => 'bg-yellow-500',
    'red' => 'bg-red-500',
    'purple' => 'bg-purple-500',
    'indigo' => 'bg-indigo-500',
];
@endphp

<div class="bg-white rounded-xl shadow-sm p-6">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm font-medium text-gray-500">{{ $label }}</p>
            <p class="text-2xl font-bold text-gray-900 mt-1">{{ $value }}</p>
            @if($trend)
            <p class="text-sm mt-1 {{ $trendUp ? 'text-green-600' : 'text-red-600' }}">
                @if($trendUp)
                <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
                </svg>
                @else
                <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                </svg>
                @endif
                {{ $trend }}
            </p>
            @endif
        </div>
        @if($icon)
        <div class="{{ $colors[$color] }} text-white p-3 rounded-lg">
            {!! $icon !!}
        </div>
        @endif
    </div>
</div>
