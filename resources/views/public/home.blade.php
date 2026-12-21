@extends('layouts.public')

@section('title', 'Advance Resuscitation Academy — Professional Medical Education')

@section('content')
{{-- HERO --}}
<section class="relative bg-navy-900 text-white overflow-hidden">
    <div class="absolute inset-0 opacity-20" style="background-image: url('https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?w=1600&auto=format&fit=crop'); background-size: cover; background-position: center;"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 lg:py-32">
        <div class="max-w-3xl">
            <span class="inline-block px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs font-semibold uppercase tracking-wide">Professional Medical Education</span>
            <h1 class="mt-4 text-4xl md:text-5xl lg:text-6xl font-bold leading-tight">
                World-class resuscitation & emergency care training
            </h1>
            <p class="mt-6 text-lg text-navy-200 max-w-2xl">
                Evidence-based courses for healthcare professionals. ATLS, BLS, ACLS, ITLS, CPR, and Patient Safety — taught with clarity, rigour, and real clinical relevance.
            </p>
            <div class="mt-8 flex flex-wrap gap-4">
                <a href="{{ route('courses.index') }}" class="inline-flex items-center px-6 py-3 rounded-lg bg-teal-500 hover:bg-teal-600 text-white font-semibold text-sm transition-colors">Explore Courses</a>
                <a href="{{ route('register') }}" class="inline-flex items-center px-6 py-3 rounded-lg border-2 border-white/30 hover:border-white text-white font-semibold text-sm transition-colors">Start Learning</a>
            </div>
        </div>
    </div>
</section>

{{-- STATS --}}
<section class="bg-white border-b border-navy-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <div class="text-center"><p class="text-3xl font-bold text-navy-900">{{ $stats['students'] }}+</p><p class="text-sm text-navy-500 mt-1">Students</p></div>
            <div class="text-center"><p class="text-3xl font-bold text-navy-900">{{ $stats['courses'] }}+</p><p class="text-sm text-navy-500 mt-1">Courses</p></div>
            <div class="text-center"><p class="text-3xl font-bold text-navy-900">{{ $stats['enrollments'] }}+</p><p class="text-sm text-navy-500 mt-1">Enrollments</p></div>
            <div class="text-center"><p class="text-3xl font-bold text-navy-900">{{ $stats['categories'] }}</p><p class="text-sm text-navy-500 mt-1">Categories</p></div>
        </div>
    </div>
</section>

{{-- TRAINING AREAS --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="flex items-end justify-between mb-8">
        <div>
            <h2 class="text-3xl font-bold text-navy-900">Training Areas</h2>
            <p class="mt-2 text-navy-600">Specialised education across the full spectrum of emergency care.</p>
        </div>
    </div>
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($categories as $cat)
            <a href="{{ route('categories.show', $cat->slug) }}" class="group bg-white rounded-xl overflow-hidden border border-navy-100 hover:shadow-lg transition-shadow">
                <div class="h-40 bg-navy-100 overflow-hidden">
                    @if($cat->image)
                        <img src="{{ $cat->image }}" alt="{{ $cat->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" loading="lazy">
                    @endif
                </div>
                <div class="p-5">
                    <h3 class="font-semibold text-navy-900 group-hover:text-teal-600">{{ $cat->name }}</h3>
                    <p class="mt-2 text-sm text-navy-600 line-clamp-2">{{ $cat->description }}</p>
                    <p class="mt-3 text-xs font-medium text-teal-600">{{ $cat->courses_count }} {{ Str::plural('course', $cat->courses_count) }}</p>
                </div>
            </a>
        @endforeach
    </div>
</section>

{{-- FEATURED COURSES --}}
@if($featuredCourses->count())
<section class="bg-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between mb-8">
            <div>
                <h2 class="text-3xl font-bold text-navy-900">Featured Courses</h2>
                <p class="mt-2 text-navy-600">Selected by our academic team for exceptional quality.</p>
            </div>
            <a href="{{ route('courses.index') }}" class="text-sm font-semibold text-teal-600 hover:text-teal-700">View all →</a>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($featuredCourses as $course)
                @include('public.courses._card', ['course' => $course])
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- POPULAR --}}
@if($popularCourses->count())
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="flex items-end justify-between mb-8">
        <div>
            <h2 class="text-3xl font-bold text-navy-900">Popular Courses</h2>
            <p class="mt-2 text-navy-600">Most enrolled by healthcare professionals.</p>
        </div>
    </div>
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($popularCourses as $course)
            @include('public.courses._card', ['course' => $course])
        @endforeach
    </div>
</section>
@endif

{{-- WHY CHOOSE US --}}
<section class="bg-navy-900 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-bold text-center">Why Advance Resuscitation Academy</h2>
        <div class="mt-10 grid md:grid-cols-3 gap-8">
            <div>
                <div class="w-12 h-12 rounded-lg bg-teal-500/20 flex items-center justify-center text-teal-400 font-bold">01</div>
                <h3 class="mt-4 text-lg font-semibold">Evidence-based content</h3>
                <p class="mt-2 text-sm text-navy-300">Curriculum aligned with current international resuscitation and trauma guidelines.</p>
            </div>
            <div>
                <div class="w-12 h-12 rounded-lg bg-teal-500/20 flex items-center justify-center text-teal-400 font-bold">02</div>
                <h3 class="mt-4 text-lg font-semibold">Expert instructors</h3>
                <p class="mt-2 text-sm text-navy-300">Learn from practising clinicians and educators in emergency medicine and critical care.</p>
            </div>
            <div>
                <div class="w-12 h-12 rounded-lg bg-teal-500/20 flex items-center justify-center text-teal-400 font-bold">03</div>
                <h3 class="mt-4 text-lg font-semibold">Flexible learning</h3>
                <p class="mt-2 text-sm text-navy-300">Study on any device, at your own pace, with structured progress and assessment tracking.</p>
            </div>
        </div>
    </div>
</section>

{{-- HOW IT WORKS --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <h2 class="text-3xl font-bold text-navy-900 text-center">How Learning Works</h2>
    <div class="mt-10 grid md:grid-cols-4 gap-6">
        @foreach([
            ['Discover', 'Browse courses and choose the right training for your role.'],
            ['Enrol', 'Secure checkout via Paystack or Flutterwave, or enrol free.'],
            ['Learn', 'Video lessons, written theory, downloadable resources, and quizzes.'],
            ['Get Certified', 'Complete all requirements to receive a verifiable certificate.'],
        ] as $i => $step)
            <div class="bg-white rounded-xl border border-navy-100 p-6">
                <div class="w-10 h-10 rounded-lg bg-teal-50 text-teal-600 flex items-center justify-center font-bold">{{ $i + 1 }}</div>
                <h3 class="mt-3 font-semibold text-navy-900">{{ $step[0] }}</h3>
                <p class="mt-2 text-sm text-navy-600">{{ $step[1] }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- TESTIMONIALS --}}
@if($testimonials->count())
<section class="bg-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-bold text-navy-900 text-center">What Our Students Say</h2>
        <div class="mt-10 grid md:grid-cols-3 gap-6">
            @foreach($testimonials as $t)
                <div class="bg-navy-50 rounded-xl p-6">
                    <p class="text-navy-800 italic">"{{ $t->quote }}"</p>
                    <div class="mt-4 flex items-center gap-3">
                        @if($t->avatar)
                            <img src="{{ $t->avatar }}" alt="{{ $t->name }}" class="w-10 h-10 rounded-full object-cover" loading="lazy">
                        @endif
                        <div>
                            <p class="font-semibold text-navy-900 text-sm">{{ $t->name }}</p>
                            <p class="text-xs text-navy-500">{{ $t->title }}@if($t->institution), {{ $t->institution }}@endif</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- INSTRUCTORS --}}
@if($instructors->count())
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <h2 class="text-3xl font-bold text-navy-900 text-center">Our Instructors</h2>
    <div class="mt-10 grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($instructors as $instructor)
            <div class="bg-white rounded-xl border border-navy-100 p-6 text-center">
                <div class="w-20 h-20 mx-auto rounded-full bg-navy-100 flex items-center justify-center text-navy-700 font-bold text-xl">
                    {{ Str::initials($instructor->name) }}
                </div>
                <h3 class="mt-3 font-semibold text-navy-900">{{ $instructor->name }}</h3>
                <p class="text-sm text-navy-500">{{ $instructor->designation ?? 'Instructor' }}</p>
            </div>
        @endforeach
    </div>
</section>
@endif

{{-- FAQ --}}
@if($faqs->count())
<section class="bg-white py-16">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-bold text-navy-900 text-center">Frequently Asked Questions</h2>
        <div class="mt-10 space-y-3" x-data="{ open: 0 }">
            @foreach($faqs as $i => $faq)
                <div class="border border-navy-100 rounded-xl bg-white">
                    <button @click="open = open === {{ $i }} ? null : {{ $i }}" class="w-full text-left px-5 py-4 flex justify-between items-center">
                        <span class="font-medium text-navy-900">{{ $faq->question }}</span>
                        <svg class="w-5 h-5 text-navy-500" :class="open === {{ $i }} ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="open === {{ $i }}" x-collapse class="px-5 pb-4 text-sm text-navy-600">
                        {{ $faq->answer }}
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- CTA --}}
<section class="bg-navy-900 text-white py-16">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-bold">Ready to advance your clinical practice?</h2>
        <p class="mt-4 text-navy-300">Join healthcare professionals advancing their resuscitation and emergency care skills.</p>
        <a href="{{ route('courses.index') }}" class="mt-8 inline-flex items-center px-8 py-3 rounded-lg bg-teal-500 hover:bg-teal-600 text-white font-semibold">Explore Courses</a>
    </div>
</section>
@endsection