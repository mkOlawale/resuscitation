@extends('layouts.dashboard')
@section('title', 'Quiz Result')
@section('header', 'Quiz Result — '.$quiz->title)
@section('content')
<x-card class="mb-6 {{ $attempt->is_passed ? 'border-teal-200 bg-teal-50' : 'border-amber-200 bg-amber-50' }}">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-navy-900">
                @if(!$attempt->is_graded)
                    Pending Grading
                @elseif($attempt->is_passed)
                    Passed ✓
                @else
                    Not Passed
                @endif
            </h2>
            <p class="mt-1 text-navy-700">
                Score: <strong>{{ $attempt->score }} / {{ $attempt->total_marks }}</strong> ({{ $attempt->percentage }}%)
            </p>
            <p class="text-xs text-navy-500 mt-1">Pass mark: {{ $quiz->pass_percentage }}%</p>
        </div>
        <a href="{{ route('quizzes.show', [$course, $quiz]) }}" class="text-sm text-teal-600 hover:underline">← Back to Quiz</a>
    </div>
</x-card>

@if($quiz->show_explanations || $quiz->show_results_immediately)
    <h3 class="text-lg font-semibold text-navy-900 mb-3">Review</h3>
    <div class="space-y-3">
        @foreach($attempt->answers as $answer)
            @php $question = $answer->question; @endphp
            <x-card>
                <p class="font-medium text-navy-900">{{ $question->question }}</p>
                <div class="mt-2 text-sm">
                    @if($question->type === 'short_answer')
                        <p class="text-navy-700">Your answer: <em>{{ $answer->text_answer ?: '—' }}</em></p>
                        <p class="mt-1 text-navy-500">Marks: {{ $answer->marks_awarded }} / {{ $question->marks }} @if($answer->needs_manual_grading) <span class="text-amber-600">(Pending manual grading)</span> @endif</p>
                    @else
                        @foreach($question->options as $opt)
                            @php
                                $selected = in_array($opt->id, $answer->selected_option_ids ?? []);
                            @endphp
                            <p class="flex items-center gap-2 {{ $opt->is_correct ? 'text-teal-700 font-semibold' : ($selected ? 'text-red-700' : 'text-navy-600') }}">
                                @if($selected) ● @else ○ @endif
                                {{ $opt->option_text }}
                                @if($opt->is_correct) ✓ @endif
                                @if($selected && !$opt->is_correct) ✗ @endif
                            </p>
                        @endforeach
                        <p class="mt-2 text-navy-500">Marks: {{ $answer->marks_awarded }} / {{ $question->marks }}</p>
                    @endif
                    @if($quiz->show_explanations && $question->explanation)
                        <p class="mt-2 text-navy-600 text-xs bg-navy-50 p-2 rounded">{{ $question->explanation }}</p>
                    @endif
                </div>
            </x-card>
        @endforeach
    </div>
@endif
@endsection