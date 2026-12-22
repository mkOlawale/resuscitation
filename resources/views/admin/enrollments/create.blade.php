@extends('layouts.dashboard')
@section('title', 'Manual Enrollment')
@section('header', 'Manual Enrollment')
@section('content')
<x-card>
    <form method="POST" action="{{ route('admin.enrollments.store') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-navy-800 mb-1.5">Student</label>
            <select name="user_id" required class="w-full rounded-lg border border-navy-200 px-3 py-2.5 text-sm">
                <option value="">— Select Student —</option>
                @foreach($students as $s)
                    <option value="{{ $s->id }}">{{ $s->name }} ({{ $s->email }})</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-navy-800 mb-1.5">Course</label>
            <select name="course_id" required class="w-full rounded-lg border border-navy-200 px-3 py-2.5 text-sm">
                <option value="">— Select Course —</option>
                @foreach($courses as $c)
                    <option value="{{ $c->id }}">{{ $c->title }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-3">
            <x-button type="submit" variant="primary">Enroll</x-button>
            <a href="{{ route('admin.enrollments.index') }}" class="px-4 py-2.5 rounded-lg border border-navy-200 text-sm text-navy-700 hover:bg-navy-50">Cancel</a>
        </div>
    </form>
</x-card>
@endsection