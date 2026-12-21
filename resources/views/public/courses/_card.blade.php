<div class="bg-white rounded-xl overflow-hidden border border-navy-100 hover:shadow-lg transition-shadow flex flex-col">
    <a href="{{ route('courses.show', $course->slug) }}" class="block h-44 bg-navy-100 overflow-hidden">
        @if($course->thumbnail)
            <img src="{{ $course->thumbnail }}" alt="{{ $course->title }}" class="w-full h-full object-cover" loading="lazy">
        @endif
    </a>
    <div class="p-5 flex-1 flex flex-col">
        <div class="flex items-center gap-2 text-xs">
            @if($course->category)
                <span class="text-teal-600 font-semibold">{{ $course->category->name }}</span>
            @endif
            @if($course->is_featured)
                <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 font-medium">Featured</span>
            @endif
        </div>
        <h3 class="mt-2 font-semibold text-navy-900 leading-snug">
            <a href="{{ route('courses.show', $course->slug) }}" class="hover:text-teal-600">{{ $course->title }}</a>
        </h3>
        <p class="mt-2 text-sm text-navy-600 line-clamp-2">{{ $course->short_description }}</p>
        <div class="mt-4 pt-4 border-t border-navy-100 flex items-center justify-between">
            <div>
                @if($course->is_free)
                    <span class="text-teal-600 font-bold">Free</span>
                @else
                    <span class="text-navy-900 font-bold">₦{{ number_format($course->price, 0) }}</span>
                @endif
            </div>
            <span class="text-xs text-navy-500">{{ ucfirst($course->level) }}</span>
        </div>
    </div>
</div>