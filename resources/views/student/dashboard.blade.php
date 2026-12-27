@extends('layouts.dashboard')
@section('title', 'My Learning')
@section('header', 'My Learning')

@section('content')
<x-card class="mb-6 bg-gradient-to-r from-navy-800 to-navy-900 text-white border-0">
    <h2 class="text-xl font-bold">Welcome back, {{ auth()->user()->name }}</h2>
    <p class="mt-1 text-navy-200 text-sm">Continue your learning journey.</p>
</x-card>

<div class="grid grid-cols-3 gap-4 mb-6"> 
    <x-stat-card label="Enrolled" :value="$stats['enrolled']" />
    <x-stat-card label="In Progress" :value="$stats['in_progress']" />
    <x-stat-card label="Completed" :value="$stats['completed']" />
</div>

@if($enrollments->count())
    <h2 class="text-lg font-semibold text-navy-900 mb-4">My Courses</h2>
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($enrollments as $enrollment)
            @php
                $course = $enrollment->course;
                $p = $progressData[$course->id] ?? ['percentage' => 0, 'completed' => 0, 'total' => 0];
            @endphp
            <div class="bg-white rounded-xl border border-navy-100 overflow-hidden flex flex-col">
                <div class="h-36 bg-navy-100 overflow-hidden">
                   @if($course->thumbnail_url)
                        <img src="{{ $course->thumbnail_url }}" alt="{{ $course->title }}" class="w-full h-full object-cover">
                    @endif
                </div>
                <div class="p-5 flex-1 flex flex-col">
                    <p class="text-xs font-semibold text-teal-600">{{ $course->category->name }}</p>
                    <h3 class="mt-1 font-semibold text-navy-900">{{ $course->title }}</h3>

                    <div class="mt-4">
                        <div class="flex justify-between text-xs text-navy-600 mb-1">
                            <span>{{ $p['completed'] }} / {{ $p['total'] }} lessons</span>
                            <span class="font-semibold">{{ $p['percentage'] }}%</span>
                        </div>
                        <div class="w-full bg-navy-100 rounded-full h-2 overflow-hidden">
                            <div class="bg-teal-500 h-full transition-all" style="width: {{ $p['percentage'] }}%"></div>
                        </div>
                    </div>

                    <div class="mt-4 pt-4 border-t border-navy-100">
                        @if($enrollment->completed_at)
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-teal-100 text-teal-800 text-xs font-medium">✓ Completed</span>
                        @endif
                      <div class="mt-2 grid grid-cols-2 gap-2">
    <a href="{{ route('learn.overview', $course) }}"
       class="w-full bg-teal-500 hover:bg-teal-600 text-white text-sm font-semibold px-3 py-2 rounded-lg text-center">
        {{ $enrollment->completed_at ? 'Review' : ($p['percentage'] > 0 ? 'Continue' : 'Start') }}
    </a>
    <form method="POST" action="{{ route('learn.start', $course) }}">
        @csrf
        <button type="submit" class="w-full bg-navy-800 hover:bg-navy-900 text-white text-sm font-semibold px-3 py-2 rounded-lg">
            Open
        </button>
    </form>
</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    <x-card padding="p-10 text-center">
        <p class="text-navy-600">You haven't enrolled in any courses yet.</p>
        <a href="{{ route('courses.index') }}" class="mt-4 inline-flex items-center px-6 py-2.5 rounded-lg bg-teal-500 hover:bg-teal-600 text-white font-semibold text-sm">Explore Courses</a>
    </x-card>
@endif
@endsection