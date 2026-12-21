@extends('layouts.dashboard')
@section('title', 'Questions')
@section('header', 'Questions — '.$quiz->title)
@section('content')
<div class="flex justify-between mb-4">
    <a href="{{ route('admin.courses.quizzes.index', $course) }}" class="text-sm text-navy-600 hover:text-teal-600">← Back to Quizzes</a>
    <a href="{{ route('admin.courses.quizzes.questions.create', [$course, $quiz]) }}" class="bg-teal-500 hover:bg-teal-600 text-white text-sm font-semibold px-4 py-2 rounded-lg">+ New Question</a>
</div>
@if($questions->count())
    <div class="space-y-3">
        @foreach($questions as $i => $q)
            <x-card>
                <div class="flex items-start justify-between gap-4">
                    <div class="flex-1">
                        <p class="text-xs font-semibold text-teal-600 mb-1">Q{{ $i + 1 }} · {{ ucfirst(str_replace('_', ' ', $q->type)) }} · {{ $q->marks }} mark(s)</p>
                        <p class="font-medium text-navy-900">{{ $q->question }}</p>
                        @if(in_array($q->type, ['multiple_choice', 'multiple_select', 'true_false']))
                            <ul class="mt-2 space-y-1 text-sm">
                                @foreach($q->options as $opt)
                                    <li class="flex items-center gap-2 {{ $opt->is_correct ? 'text-teal-700 font-semibold' : 'text-navy-600' }}">
                                        @if($opt->is_correct) ✓ @else ○ @endif {{ $opt->option_text }}
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                    <div class="text-xs whitespace-nowrap">
                        <a href="{{ route('admin.courses.quizzes.questions.edit', [$course, $quiz, $q]) }}" class="text-teal-600 hover:underline">Edit</a>
                        <form method="POST" action="{{ route('admin.courses.quizzes.questions.destroy', [$course, $quiz, $q]) }}" class="inline ml-2" onsubmit="return confirm('Delete question?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600 hover:underline">Delete</button>
                        </form>
                    </div>
                </div>
            </x-card>
        @endforeach
    </div>
@else
    <x-card padding="p-10 text-center text-navy-500">No questions yet. Add the first one.</x-card>
@endif
@endsection