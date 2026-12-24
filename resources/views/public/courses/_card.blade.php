<article class="group bg-white rounded-2xl overflow-hidden border border-navy-100 hover:border-navy-200 hover:shadow-xl hover:shadow-navy-900/5 transition-all flex flex-col">
    <a href="{{ route('courses.show', $course->slug) }}" class="relative block aspect-[16/10] bg-navy-100 overflow-hidden">
        @if($course->thumbnail_url)
            <img src="{{ $course->thumbnail_url }}" alt="{{ $course->title }}"
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy">
        @endif
        <div class="absolute top-3 left-3 flex gap-1.5">
            @if($course->is_featured)
                <span class="px-2.5 py-1 rounded-full bg-amber-400 text-amber-950 text-[10px] font-bold uppercase tracking-wider">Featured</span>
            @endif
            @if($course->is_free)
                <span class="px-2.5 py-1 rounded-full bg-teal-500 text-white text-[10px] font-bold uppercase tracking-wider">Free</span>
            @endif
        </div>
        <div class="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-white/90 backdrop-blur text-navy-800 text-[10px] font-semibold uppercase tracking-wider">
            {{ ucfirst($course->level) }}
        </div>
    </a>

    <div class="p-5 flex-1 flex flex-col">
        @if($course->category)
            <p class="text-xs font-semibold text-teal-600 uppercase tracking-wider">{{ $course->category->name }}</p>
        @endif

        <h3 class="mt-2 font-bold text-navy-900 leading-snug line-clamp-2 group-hover:text-teal-600 transition-colors">
            <a href="{{ route('courses.show', $course->slug) }}">{{ $course->title }}</a>
        </h3>

        <p class="mt-2 text-sm text-navy-600 line-clamp-2 leading-relaxed">{{ $course->short_description }}</p>

        <div class="mt-4 flex items-center gap-3 text-xs text-navy-500">
            @if($course->instructor)
                <span class="truncate">{{ $course->instructor->name }}</span>
            @endif
            <span class="w-1 h-1 rounded-full bg-navy-300"></span>
            <span>{{ intdiv($course->duration_minutes, 60) }}h {{ $course->duration_minutes % 60 }}m</span>
        </div>

        <div class="mt-4 pt-4 border-t border-navy-100 flex items-center justify-between">
            <div>
                @if($course->is_free)
                    <span class="text-lg font-bold text-teal-600">Free</span>
                @else
                    <span class="text-lg font-bold text-navy-900">₦{{ number_format($course->price, 0) }}</span>
                @endif
            </div>
            <span class="inline-flex items-center gap-1 text-sm font-semibold text-navy-900 group-hover:text-teal-600">
                View
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </span>
        </div>
    </div>
</article>