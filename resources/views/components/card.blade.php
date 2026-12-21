@props(['padding' => 'p-6'])

<div {{ $attributes->merge(['class' => "bg-white rounded-xl border border-navy-100 shadow-sm {$padding}"]) }}>
    {{ $slot }}
</div>