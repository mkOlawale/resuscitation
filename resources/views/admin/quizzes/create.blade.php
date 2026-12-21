@extends('layouts.dashboard')
@section('title', 'New Quiz')
@section('header', 'New Quiz — '.$course->title)
@section('content')
<form method="POST" action="{{ route('admin.courses.quizzes.store', $course) }}">
    @csrf
    @include('admin.quizzes._form')
    <div class="mt-4 flex gap-3">
        <x-button type="submit" variant="primary">Create Quiz</x-button>
        <a href="{{ route('admin.courses.quizzes.index', $course) }}" class="px-4 py-2.5 rounded-lg border border-navy-200 text-sm text-navy-700 hover:bg-navy-50">Cancel</a>
    </div>
</form>
@endsection