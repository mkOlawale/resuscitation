@extends('layouts.dashboard')
@section('title', 'Edit Course')
@section('header', 'Edit Course')
@section('content')
<form method="POST" action="{{ route('admin.courses.update', $course) }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    @include('admin.courses._form', ['course' => $course])
    <div class="mt-6 flex gap-3">
        <x-button type="submit" variant="primary">Save Changes</x-button>
        <a href="{{ route('admin.courses.index') }}" class="px-4 py-2.5 rounded-lg border border-navy-200 text-sm text-navy-700 hover:bg-navy-50">Cancel</a>
    </div>
</form>
@endsection