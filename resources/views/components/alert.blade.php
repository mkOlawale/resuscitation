@props(['type' => 'info'])

@php
$styles = match($type) {
    'success' => 'bg-teal-50 border-teal-200 text-teal-800',
    'error' => 'bg-red-50 border-red-200 text-red-800',
    'warning' => 'bg-amber-50 border-amber-200 text-amber-800',
    default => 'bg-navy-50 border-navy-200 text-navy-800',
};
@endphp

<div {{ $attributes->merge(['class' => "rounded-lg border px-4 py-3 text-sm {$styles}"]) }}>
    {{ $slot }}
</div>