@extends('layouts.public')

@section('title', 'Advance Resuscitation Academy — Professional Medical Training')

@section('content')
<section class="bg-navy-900 text-white py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-4xl md:text-5xl font-bold max-w-3xl">
            Professional Resuscitation & Emergency Care Education
        </h1>
        <p class="mt-6 text-lg text-navy-200 max-w-2xl">
            Evidence-based training for healthcare professionals. ATLS, BLS, ACLS, ITLS, CPR, and Patient Safety.
        </p>
        <div class="mt-8 flex gap-4">
            <a href="#" class="inline-flex items-center px-6 py-3 rounded-lg bg-teal-500 hover:bg-teal-600 text-white font-semibold text-sm transition-colors">
                Explore Courses
            </a>
            <a href="#" class="inline-flex items-center px-6 py-3 rounded-lg border-2 border-white/30 hover:border-white text-white font-semibold text-sm transition-colors">
                Start Learning
            </a>
        </div>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <h2 class="text-2xl font-bold text-navy-900">Training Areas</h2>
    <div class="mt-8 grid md:grid-cols-3 gap-6">
        @foreach(['ATLS', 'BLS', 'ACLS', 'ITLS', 'CPR', 'Patient Safety'] as $area)
            <x-card>
                <h3 class="font-semibold text-navy-900">{{ $area }}</h3>
                <p class="mt-2 text-sm text-navy-600">Professional training in {{ $area }}.</p>
            </x-card>
        @endforeach
    </div>
</section>
@endsection