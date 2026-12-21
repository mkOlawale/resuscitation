@extends('layouts.dashboard')
@section('title', 'New Lesson')
@section('header', 'New Lesson — '.$module->title)
@section('content')
<form method="POST" action="{{ route('admin.courses.modules.lessons.store', [$course, $module]) }}">
    @csrf
    <x-card>
        @include('admin.lessons._form')
    </x-card>
    <div class="mt-4 flex gap-3">
        <x-button type="submit" variant="primary">Create Lesson</x-button>
        <a href="{{ route('admin.courses.modules.lessons.index', [$course, $module]) }}" class="px-4 py-2.5 rounded-lg border border-navy-200 text-sm text-navy-700 hover:bg-navy-50">Cancel</a>
    </div>
</form>
@endsection