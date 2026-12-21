@props(['variant' => 'primary', 'type' => 'button'])

@php
$classes = match($variant) {
    'primary' => 'bg-navy-800 hover:bg-navy-900 text-white',
    'secondary' => 'bg-teal-500 hover:bg-teal-600 text-white',
    'outline' => 'border-2 border-navy-800 text-navy-800 hover:bg-navy-50',
    'ghost' => 'text-navy-700 hover:bg-navy-50',
    'danger' => 'bg-red-600 hover:bg-red-700 text-white',
    default => 'bg-navy-800 hover:bg-navy-900 text-white',
};
@endphp

<button type="{{ $type }}" {{ $attributes->merge(['class' => "inline-flex items-center justify-center px-5 py-2.5 rounded-lg font-semibold text-sm transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-navy-500 {$classes}"]) }}>
    {{ $slot }}
</button>