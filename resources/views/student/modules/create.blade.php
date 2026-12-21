@extends('layouts.dashboard')
@section('title', 'New Module')
@section('header', 'New Module — '.$course->title)
@section('content')
<x-card>
    <form method="POST" action="{{ route('admin.courses.modules.store', $course) }}" class="space-y-4">
        @csrf
        <x-input name="title" label="Title" required />
        <div>
            <label class="block text-sm font-medium text-navy-800 mb-1.5">Description</label>
            <textarea name="description" rows="3" class="w-full rounded-lg border border-navy-200 px-3 py-2.5 text-sm">{{ old('description') }}</textarea>
        </div>
        <x-input name="sort_order" type="number" label="Sort Order" :value="old('sort_order', 0)" />
        <div class="flex items-center gap-2">
            <input type="hidden" name="is_published" value="0">
            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', true)) class="rounded">
            <label class="text-sm text-navy-800">Published</label>
        </div>
        <div class="flex gap-3">
            <x-button type="submit" variant="primary">Create Module</x-button>
            <a href="{{ route('admin.courses.modules.index', $course) }}" class="px-4 py-2.5 rounded-lg border border-navy-200 text-sm text-navy-700 hover:bg-navy-50">Cancel</a>
        </div>
    </form>
</x-card>
@endsection