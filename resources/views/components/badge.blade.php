@props(['variant' => 'default'])

@php
$styles = match($variant) {
    'success' => 'bg-teal-100 text-teal-800',
    'warning' => 'bg-amber-100 text-amber-800',
    'danger' => 'bg-red-100 text-red-800',
    'info' => 'bg-navy-100 text-navy-800',
    default => 'bg-navy-100 text-navy-700',
};
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {$styles}"]) }}>
    {{ $slot }}
</span>