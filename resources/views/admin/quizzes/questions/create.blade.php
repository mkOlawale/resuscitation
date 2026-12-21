@extends('layouts.dashboard')
@section('title', 'New Question')
@section('header', 'New Question — '.$quiz->title)
@section('content')
<form method="POST" action="{{ route('admin.courses.quizzes.questions.store', [$course, $quiz]) }}">
    @csrf
    <x-card>
        @include('admin.quizzes.questions._form')
    </x-card>
    <div class="mt-4 flex gap-3">
        <x-button type="submit" variant="primary">Add Question</x-button>
        <a href="{{ route('admin.courses.quizzes.questions.index', [$course, $quiz]) }}" class="px-4 py-2.5 rounded-lg border border-navy-200 text-sm text-navy-700 hover:bg-navy-50">Cancel</a>
    </div>
</form>
@endsection