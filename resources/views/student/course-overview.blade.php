@extends('layouts.dashboard')

@section('title', $course->title)
@section('header', $course->title)

@section('content')
<a href="{{ route('student.dashboard') }}" class="text-sm text-navy-600 hover:text-teal-600">← Back to My Learning</a>

<x-card class="mt-4 mb-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-navy-900">{{ $course->title }}</h2>
            <p class="text-sm text-navy-600 mt-1">{{ $course->short_description }}</p>
        </div>
        <div class="text-right">
            <p class="text-2xl font-bold text-teal-600">{{ $progress['percentage'] }}%</p>
            <p class="text-xs text-navy-500">{{ $progress['completed'] }} / {{ $progress['total'] }} lessons</p>
        </div>
    </div>
    <div class="mt-4 w-full bg-navy-100 rounded-full h-2 overflow-hidden">
        <div class="bg-teal-500 h-full transition-all" style="width: {{ $progress['percentage'] }}%"></div>
    </div>
</x-card>

<div class="grid lg:grid-cols-3 gap-6">
    {{-- Curriculum --}}
    <div class="lg:col-span-2 space-y-4">
        <h3 class="font-semibold text-navy-900 text-lg">Course Content</h3>
        @foreach($course->modules as $module)
            <x-card>
                <h4 class="font-semibold text-navy-900">{{ $module->title }}</h4>
                <ul class="mt-3 space-y-2">
                    @foreach($module->lessons as $l)
                        @php $isComplete = in_array($l->id, $completedIds); @endphp
                        <li>
                            <a href="{{ route('learn.lesson', [$course, $l]) }}"
                               class="flex items-center gap-3 p-3 rounded-lg border border-navy-100 hover:bg-navy-50 transition-colors">
                                @if($isComplete)
                                    <span class="text-teal-500 flex-shrink-0">✓</span>
                                @else
                                    <span class="text-navy-300 flex-shrink-0">○</span>
                                @endif
                                <span class="flex-1 text-sm text-navy-800">{{ $l->title }}</span>
                                <span class="text-xs text-navy-500">{{ ucfirst($l->type) }} · {{ $l->duration_minutes }}m</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </x-card>
        @endforeach
    </div>

    {{-- Assessments --}}
    <div>
        <h3 class="font-semibold text-navy-900 text-lg mb-4">Assessments</h3>
        @if($quizzes->count())
            <div class="space-y-3">
                @foreach($quizzes as $q)
                    @php
                        $attempts = $attemptsByQuiz[$q->id] ?? collect();
                        $best = $attempts->where('is_graded', true)->sortByDesc('percentage')->first();
                        $passed = $best && $best->is_passed;
                    @endphp
                    <x-card>
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="font-semibold text-navy-900 text-sm">{{ $q->title }}</p>
                                <p class="text-xs text-navy-500 mt-1">
                                    {{ $q->questions_count }} {{ Str::plural('question', $q->questions_count) }} · {{ $q->pass_percentage }}% to pass
                                </p>
                                @if($q->is_mandatory)
                                    <x-badge variant="warning" class="mt-2">Required</x-badge>
                                @endif
                                @if($passed)
                                    <x-badge variant="success" class="mt-2">Passed</x-badge>
                                @elseif($attempts->count() > 0)
                                    <x-badge class="mt-2">Attempted</x-badge>
                                @endif
                            </div>
                            <a href="{{ route('quizzes.show', [$course, $q]) }}"
                               class="bg-teal-500 hover:bg-teal-600 text-white text-xs font-semibold px-3 py-2 rounded-lg whitespace-nowrap">
                                {{ $attempts->count() ? 'View' : 'Start' }}
                            </a>
                        </div>
                    </x-card>
                @endforeach
            </div>
        @else
            <x-card padding="p-6 text-center">
                <p class="text-sm text-navy-500">No assessments published yet.</p>
            </x-card>
        @endif
    </div>
</div>
@endsection