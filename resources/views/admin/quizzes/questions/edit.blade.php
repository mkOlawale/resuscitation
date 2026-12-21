@extends('layouts.dashboard')
@section('title', 'Edit Question')
@section('header', 'Edit Question — '.$quiz->title)
@section('content')
<form method="POST" action="{{ route('admin.courses.quizzes.questions.update', [$course, $quiz, $question]) }}">
    @csrf @method('PUT')
    <x-card>
        @include('admin.quizzes.questions._form', ['question' => $question])
    </x-card>
    <div class="mt-4 flex gap-3">
        <x-button type="submit" variant="primary">Save Changes</x-button>
        <a href="{{ route('admin.courses.quizzes.questions.index', [$course, $quiz]) }}" class="px-4 py-2.5 rounded-lg border border-navy-200 text-sm text-navy-700 hover:bg-navy-50">Cancel</a>
    </div>
</form>
@endsection