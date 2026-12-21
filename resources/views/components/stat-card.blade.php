@props(['label', 'value', 'icon' => null])

<div class="bg-white rounded-xl border border-navy-100 p-5">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm font-medium text-navy-500">{{ $label }}</p>
            <p class="text-2xl font-bold text-navy-900 mt-1">{{ $value }}</p>
        </div>
        @if($icon)
            <div class="w-10 h-10 rounded-lg bg-teal-50 flex items-center justify-center text-teal-600">
                {!! $icon !!}
            </div>
        @endif
    </div>
</div>