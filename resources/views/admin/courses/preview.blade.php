@extends('layouts.dashboard')
@section('title', 'Preview Course')
@section('header', 'Preview: '.$course->title)
@section('content')
<x-alert type="info" class="mb-4">Preview mode — students see the public view at <a href="{{ route('courses.show', $course->slug) }}" class="underline" target="_blank">{{ route('courses.show', $course->slug) }}</a> (only works when published).</x-alert>

<x-card>
    <h1 class="text-2xl font-bold text-navy-900">{{ $course->title }}</h1>
    <p class="mt-2 text-navy-600">{{ $course->short_description }}</p>
    <div class="mt-4 flex gap-2">
        <x-badge>{{ $course->category->name }}</x-badge>
        <x-badge variant="{{ $course->is_published ? 'success' : 'warning' }}">{{ $course->is_published ? 'Published' : 'Draft' }}</x-badge>
    </div>
</x-card>

<div class="mt-4 space-y-3">
    @foreach($course->modules as $m)
        <x-card>
            <h3 class="font-semibold text-navy-900">{{ $m->title }}</h3>
            <ul class="mt-2 space-y-1 text-sm text-navy-600">
                @foreach($m->lessons as $l)
                    <li>{{ $l->title }} <span class="text-xs text-navy-400">({{ $l->type }})</span></li>
                @endforeach
            </ul>
        </x-card>
    @endforeach
</div>
@endsection