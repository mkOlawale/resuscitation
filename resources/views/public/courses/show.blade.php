@extends('layouts.public')

@section('title', $course->seo_title ?: $course->title.' — Advance Resuscitation Academy')
@section('meta_description', $course->seo_description ?: $course->short_description)

@section('content')
<div class="bg-navy-900 text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="{{ route('courses.index') }}" class="text-sm text-navy-300 hover:text-white">← All Courses</a>
        <div class="mt-4 grid lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2">
                <div class="flex items-center gap-2 text-xs">
                    @if($course->category)
                        <a href="{{ route('categories.show', $course->category->slug) }}" class="text-teal-400 hover:text-teal-300 font-semibold">{{ $course->category->name }}</a>
                    @endif
                    <span class="px-2 py-0.5 rounded-full bg-white/10 text-white">{{ ucfirst($course->level) }}</span>
                </div>
                <h1 class="mt-3 text-3xl md:text-4xl font-bold">{{ $course->title }}</h1>
                <p class="mt-4 text-navy-200 max-w-2xl">{{ $course->short_description }}</p>
                <div class="mt-6 flex items-center gap-6 text-sm text-navy-300">
                    @if($course->instructor)
                        <span>Instructor: <strong class="text-white">{{ $course->instructor->name }}</strong></span>
                    @endif
                    <span>{{ intdiv($course->duration_minutes, 60) }}h {{ $course->duration_minutes % 60 }}m</span>
                    @if($averageRating > 0)
                        <span>★ {{ $averageRating }} ({{ $course->approvedReviews->count() }} {{ Str::plural('review', $course->approvedReviews->count()) }})</span>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="grid lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-6">
            @if($course->description)
                <x-card>
                    <h2 class="font-semibold text-navy-900 text-lg">About this course</h2>
                    <div class="mt-3 text-sm text-navy-700 leading-relaxed">{!! nl2br(e($course->description)) !!}</div>
                </x-card>
            @endif

            @if(!empty($course->learning_objectives))
                <x-card>
                    <h2 class="font-semibold text-navy-900 text-lg">Learning Objectives</h2>
                    <ul class="mt-3 space-y-2 text-sm text-navy-700 list-disc pl-5">
                        @foreach($course->learning_objectives as $obj)
                            <li>{{ $obj }}</li>
                        @endforeach
                    </ul>
                </x-card>
            @endif

            <x-card>
                <h2 class="font-semibold text-navy-900 text-lg">Curriculum</h2>
                <div class="mt-4 space-y-3" x-data="{ open: 0 }">
                    @foreach($course->modules as $i => $module)
                        <div class="border border-navy-100 rounded-lg">
                            <button @click="open = open === {{ $i }} ? null : {{ $i }}" class="w-full text-left px-4 py-3 flex justify-between items-center">
                                <div>
                                    <p class="font-semibold text-navy-900 text-sm">{{ $module->title }}</p>
                                    <p class="text-xs text-navy-500">{{ $module->lessons->count() }} {{ Str::plural('lesson', $module->lessons->count()) }}</p>
                                </div>
                                <svg class="w-5 h-5 text-navy-500" :class="open === {{ $i }} ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div x-show="open === {{ $i }}" x-collapse class="px-4 pb-3 border-t border-navy-100">
                                <ul class="mt-2 space-y-2">
                                    @foreach($module->lessons as $lesson)
                                        <li class="flex items-center justify-between text-sm text-navy-700 py-1">
                                            <span class="flex items-center gap-2">
                                                @if($lesson->is_free_preview)
                                                    <span class="text-teal-600">▶</span>
                                                @else
                                                    <span class="text-navy-400">🔒</span>
                                                @endif
                                                {{ $lesson->title }}
                                            </span>
                                            <span class="text-xs text-navy-500">{{ $lesson->duration_minutes }}m</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endforeach
                </div>
            </x-card>

            @if($course->approvedReviews->count())
                <x-card>
                    <h2 class="font-semibold text-navy-900 text-lg">Student Reviews</h2>
                    <div class="mt-4 space-y-4">
                        @foreach($course->approvedReviews as $review)
                            <div class="border-b border-navy-100 pb-4 last:border-0 last:pb-0">
                                <div class="flex items-center gap-2">
                                    <span class="text-amber-500">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</span>
                                    <span class="text-sm font-semibold text-navy-900">{{ $review->user->name }}</span>
                                </div>
                                <p class="mt-2 text-sm text-navy-700">{{ $review->review }}</p>
                            </div>
                        @endforeach
                    </div>
                </x-card>
            @endif
        </div>

        {{-- Sidebar CTA --}}
        <aside>
            <div class="bg-white rounded-xl border border-navy-100 overflow-hidden sticky top-24">
                @if($course->thumbnail)
                    <img src="{{ $course->thumbnail }}" alt="{{ $course->title }}" class="w-full h-40 object-cover">
                @endif
                <div class="p-6">
                    @if($course->is_free)
                        <p class="text-2xl font-bold text-teal-600">Free</p>
                    @else
                        <p class="text-2xl font-bold text-navy-900">₦{{ number_format($course->price, 0) }}</p>
                        @if($course->discount_price)
                            <p class="text-sm text-navy-500 line-through">₦{{ number_format($course->discount_price, 0) }}</p>
                        @endif
                    @endif

                @if($isEnrolled)
    <form method="POST" action="{{ route('learn.start', $course) }}">
        @csrf
        <button type="submit" class="mt-4 block w-full bg-teal-500 hover:bg-teal-600 text-white font-semibold text-sm px-4 py-3 rounded-lg text-center">Continue Learning</button>
    </form>
@elseif($course->is_free)
    @auth
        <form method="POST" action="{{ route('learn.start', $course) }}">
            @csrf
            <button type="submit" class="mt-4 block w-full bg-navy-800 hover:bg-navy-900 text-white font-semibold text-sm px-4 py-3 rounded-lg text-center">Enrol Free</button>
        </form>
    @else
        <a href="{{ route('login') }}" class="mt-4 block w-full bg-navy-800 hover:bg-navy-900 text-white font-semibold text-sm px-4 py-3 rounded-lg text-center">Login to Enrol</a>
    @endauth
@else
@auth
    <a href="{{ route('checkout', $course) }}" class="mt-4 block w-full bg-navy-800 hover:bg-navy-900 text-white font-semibold text-sm px-4 py-3 rounded-lg text-center">Purchase Course</a>
@else
    <a href="{{ route('login') }}" class="mt-4 block w-full bg-navy-800 hover:bg-navy-900 text-white font-semibold text-sm px-4 py-3 rounded-lg text-center">Login to Purchase</a>
@endauth
@endif

                    <ul class="mt-6 space-y-2 text-sm text-navy-700">
                        <li>✓ {{ $course->modules->sum(fn($m) => $m->lessons->count()) }} lessons</li>
                        <li>✓ {{ intdiv($course->duration_minutes, 60) }}h {{ $course->duration_minutes % 60 }}m total</li>
                        <li>✓ {{ ucfirst($course->level) }} level</li>
                        <li>✓ Certificate of completion</li>
                    </ul>
                </div>
            </div>
        </aside>
    </div>

    @if($related->count())
        <div class="mt-12">
            <h2 class="text-2xl font-bold text-navy-900">Related Courses</h2>
            <div class="mt-6 grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($related as $course)
                    @include('public.courses._card', ['course' => $course])
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection