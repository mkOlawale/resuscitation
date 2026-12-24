@extends('layouts.public')

@section('title', 'Advance Resuscitation Academy — Professional Medical Education')

@section('content')

{{-- ═══════════════════════ HERO ═══════════════════════ --}}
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

{{-- ═══════════════════════ TRAINING AREAS ═══════════════════════ --}}
<section class="bg-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between mb-12">
            <div>
                <p class="text-xs font-bold text-teal-600 uppercase tracking-widest">Training Areas</p>
                <h2 class="mt-2 text-3xl lg:text-4xl font-bold text-navy-900 tracking-tight">Specialisations that matter</h2>
                <p class="mt-3 text-navy-600 max-w-2xl text-lg">Covering the full spectrum of emergency and critical care education.</p>
            </div>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($categories as $cat)
                <a href="{{ route('categories.show', $cat->slug) }}"
                   class="group relative rounded-2xl overflow-hidden aspect-[4/3] flex items-end p-6 bg-navy-900">
                    @if($cat->image)
                        <img src="{{ $cat->image }}" alt="{{ $cat->name }}"
                             class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                             loading="lazy">
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-navy-900 via-navy-900/60 to-transparent"></div>
                    <div class="relative z-10 w-full">
                        <p class="text-xs font-semibold text-teal-300 uppercase tracking-wider">{{ $cat->courses_count }} {{ Str::plural('course', $cat->courses_count) }}</p>
                        <h3 class="mt-1 text-lg font-bold text-white leading-tight">{{ $cat->name }}</h3>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════════════════════ FEATURED COURSES ═══════════════════════ --}}
@if($featuredCourses->count())
<section class="bg-navy-50 py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between mb-12">
            <div>
                <p class="text-xs font-bold text-teal-600 uppercase tracking-widest">Featured</p>
                <h2 class="mt-2 text-3xl lg:text-4xl font-bold text-navy-900 tracking-tight">Handpicked for excellence</h2>
            </div>
            <a href="{{ route('courses.index') }}" class="hidden sm:inline-flex items-center gap-1 text-sm font-semibold text-navy-700 hover:text-teal-600">
                View all courses <span>→</span>
            </a>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($featuredCourses as $course)
                @include('public.courses._card', ['course' => $course])
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ═══════════════════════ WHY US ═══════════════════════ --}}
<section class="bg-navy-900 text-white py-20 relative overflow-hidden">
    <div class="absolute top-0 right-0 w-96 h-96 rounded-full bg-teal-500/10 blur-3xl"></div>
    <div class="absolute bottom-0 left-0 w-96 h-96 rounded-full bg-teal-500/5 blur-3xl"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl">
            <p class="text-xs font-bold text-teal-400 uppercase tracking-widest">Why ARA</p>
            <h2 class="mt-2 text-3xl lg:text-4xl font-bold tracking-tight">Built by clinicians. Trusted by professionals.</h2>
        </div>

        <div class="mt-14 grid md:grid-cols-3 gap-8">
            <div>
                <div class="w-12 h-12 rounded-xl bg-teal-500/20 border border-teal-500/30 flex items-center justify-center text-teal-400 font-bold">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <h3 class="mt-5 text-xl font-bold">Evidence-based content</h3>
                <p class="mt-3 text-navy-300 leading-relaxed">Aligned with current international guidelines for resuscitation, trauma, and critical care.</p>
            </div>
            <div>
                <div class="w-12 h-12 rounded-xl bg-teal-500/20 border border-teal-500/30 flex items-center justify-center text-teal-400 font-bold">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
                <h3 class="mt-5 text-xl font-bold">Expert instructors</h3>
                <p class="mt-3 text-navy-300 leading-relaxed">Learn from practising clinicians and educators in emergency medicine and critical care.</p>
            </div>
            <div>
                <div class="w-12 h-12 rounded-xl bg-teal-500/20 border border-teal-500/30 flex items-center justify-center text-teal-400 font-bold">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="mt-5 text-xl font-bold">Learn at your pace</h3>
                <p class="mt-3 text-navy-300 leading-relaxed">Study on any device, anywhere. Structured progress, assessments, and certificates built in.</p>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════ HOW IT WORKS ═══════════════════════ --}}
<section class="bg-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto">
            <p class="text-xs font-bold text-teal-600 uppercase tracking-widest">The Process</p>
            <h2 class="mt-2 text-3xl lg:text-4xl font-bold text-navy-900 tracking-tight">How learning works here</h2>
        </div>

        <div class="mt-16 grid md:grid-cols-4 gap-8">
            @foreach([
                ['01', 'Discover', 'Browse structured courses aligned to your role and specialty.'],
                ['02', 'Enrol', 'Secure checkout via Paystack or Flutterwave, or enrol free.'],
                ['03', 'Learn', 'Video lessons, written theory, resources, and interactive assessments.'],
                ['04', 'Get Certified', 'Complete requirements and receive a verifiable certificate.'],
            ] as $step)
                <div class="relative">
                    <div class="text-6xl font-black text-navy-100 leading-none">{{ $step[0] }}</div>
                    <h3 class="mt-4 text-lg font-bold text-navy-900">{{ $step[1] }}</h3>
                    <p class="mt-2 text-sm text-navy-600 leading-relaxed">{{ $step[2] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════════════════════ TESTIMONIALS ═══════════════════════ --}}
@if($testimonials->count())
<section class="bg-navy-50 py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <p class="text-xs font-bold text-teal-600 uppercase tracking-widest">Testimonials</p>
            <h2 class="mt-2 text-3xl lg:text-4xl font-bold text-navy-900 tracking-tight">Trusted by healthcare professionals</h2>
        </div>
        <div class="grid md:grid-cols-3 gap-6">
            @foreach($testimonials as $t)
                <div class="bg-white rounded-2xl p-7 border border-navy-100">
                    <div class="text-amber-400 text-lg">★★★★★</div>
                    <p class="mt-4 text-navy-800 leading-relaxed">"{{ $t->quote }}"</p>
                    <div class="mt-6 pt-6 border-t border-navy-100 flex items-center gap-3">
                        @if($t->avatar)
                            <img src="{{ $t->avatar }}" alt="{{ $t->name }}" class="w-11 h-11 rounded-full object-cover" loading="lazy">
                        @endif
                        <div>
                            <p class="font-semibold text-navy-900 text-sm">{{ $t->name }}</p>
                            <p class="text-xs text-navy-500">{{ $t->title }}@if($t->institution) · {{ $t->institution }}@endif</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ═══════════════════════ INSTRUCTORS ═══════════════════════ --}}
@if($instructors->count())
<section class="bg-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <p class="text-xs font-bold text-teal-600 uppercase tracking-widest">Our Faculty</p>
            <h2 class="mt-2 text-3xl lg:text-4xl font-bold text-navy-900 tracking-tight">Meet the instructors</h2>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($instructors as $instructor)
                <div class="text-center">
                    <div class="w-28 h-28 mx-auto rounded-full bg-gradient-to-br from-navy-700 to-navy-900 flex items-center justify-center text-white font-bold text-2xl shadow-lg">
                        {{ Str::initials($instructor->name) }}
                    </div>
                    <h3 class="mt-4 font-bold text-navy-900">{{ $instructor->name }}</h3>
                    <p class="mt-1 text-sm text-navy-500">{{ $instructor->designation ?? 'Instructor' }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ═══════════════════════ FAQ ═══════════════════════ --}}
@if($faqs->count())
<section class="bg-navy-50 py-20">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <p class="text-xs font-bold text-teal-600 uppercase tracking-widest">Questions</p>
            <h2 class="mt-2 text-3xl lg:text-4xl font-bold text-navy-900 tracking-tight">Frequently asked</h2>
        </div>
        <div class="space-y-3" x-data="{ open: 0 }">
            @foreach($faqs as $i => $faq)
                <div class="bg-white rounded-xl border border-navy-100 overflow-hidden">
                    <button @click="open = open === {{ $i }} ? null : {{ $i }}"
                            class="w-full text-left px-6 py-5 flex justify-between items-center gap-4">
                        <span class="font-semibold text-navy-900">{{ $faq->question }}</span>
                        <svg class="w-5 h-5 text-navy-500 flex-shrink-0 transition-transform"
                             :class="open === {{ $i }} ? 'rotate-180' : ''"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="open === {{ $i }}" x-collapse class="px-6 pb-5 text-navy-600 leading-relaxed">
                        {{ $faq->answer }}
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ═══════════════════════ FINAL CTA ═══════════════════════ --}}
<section class="bg-navy-900 text-white py-24 relative overflow-hidden">
    <div class="absolute inset-0 opacity-20" style="background-image: url('https://images.unsplash.com/photo-1559757175-0eb30cd8c063?w=1600&auto=format&fit=crop'); background-size: cover; background-position: center;"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-navy-900 via-navy-900/80 to-navy-900/60"></div>
    <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl lg:text-5xl font-bold tracking-tight leading-tight">
            Ready to advance your<br>clinical practice?
        </h2>
        <p class="mt-6 text-lg text-navy-200 max-w-2xl mx-auto">
            Join healthcare professionals advancing their resuscitation and emergency care skills.
        </p>
        <div class="mt-10 flex flex-wrap justify-center gap-4">
            <a href="{{ route('courses.index') }}"
               class="inline-flex items-center gap-2 px-8 py-4 rounded-xl bg-teal-500 hover:bg-teal-400 text-white font-semibold text-sm shadow-lg shadow-teal-500/30 transition-all">
                Explore Courses
            </a>
            @guest
                <a href="{{ route('register') }}"
                   class="inline-flex items-center gap-2 px-8 py-4 rounded-xl border border-white/20 hover:border-white/40 text-white font-semibold text-sm">
                    Create Account
                </a>
            @endguest
        </div>
    </div>
</section>
@endsection