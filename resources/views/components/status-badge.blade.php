@props(['status'])

@php
$statusClasses = [
    'pending' => 'bg-yellow-100 text-yellow-800',
    'success' => 'bg-green-100 text-green-800',
    'failed' => 'bg-red-100 text-red-800',
    'expired' => 'bg-gray-100 text-gray-800',
    'refunded' => 'bg-purple-100 text-purple-800',
    'active' => 'bg-blue-100 text-blue-800',
    'completed' => 'bg-green-100 text-green-800',
    'draft' => 'bg-gray-100 text-gray-800',
    'published' => 'bg-green-100 text-green-800',
    'archived' => 'bg-gray-100 text-gray-800',
];

$statusLabels = [
    'pending' => 'Menunggu',
    'success' => 'Berhasil',
    'failed' => 'Gagal',
    'expired' => 'Kedaluwarsa',
    'refunded' => 'Dikembalikan',
    'active' => 'Aktif',
    'completed' => 'Selesai',
    'draft' => 'Draft',
    'published' => 'Dipublikasi',
    'archived' => 'Diarsipkan',
];
@endphp

<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusClasses[$status] ?? 'bg-gray-100 text-gray-800' }}">
    {{ $statusLabels[$status] ?? $status }}
</span>
