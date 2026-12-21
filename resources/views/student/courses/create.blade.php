@extends('layouts.dashboard')
@section('title', 'New Course')
@section('header', 'New Course')
@section('content')
<form method="POST" action="{{ route('admin.courses.store') }}" enctype="multipart/form-data">
    @csrf
    @include('admin.courses._form')
    <div class="mt-6 flex gap-3">
        <x-button type="submit" variant="primary">Create Course</x-button>
        <a href="{{ route('admin.courses.index') }}" class="px-4 py-2.5 rounded-lg border border-navy-200 text-sm text-navy-700 hover:bg-navy-50">Cancel</a>
    </div>
</form>
@endsection