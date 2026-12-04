@props(['status'])

@php
    $colors = match ($status) {
        'applied' => 'bg-blue-100 text-blue-800',
        'shortlisted' => 'bg-indigo-100 text-indigo-800',
        'interview' => 'bg-purple-100 text-purple-800',
        'selected', 'published' => 'bg-green-100 text-green-800',
        'rejected' => 'bg-red-100 text-red-800',
        'closed' => 'bg-yellow-100 text-yellow-800',
        'withdrawn' => 'bg-gray-200 text-gray-700',
        default => 'bg-gray-100 text-gray-700',
    };
@endphp

<span {{ $attributes->merge(['class' => 'badge ' . $colors]) }}>
    {{ ucfirst(str_replace('_', ' ', $status)) }}
</span>