@extends('layouts.dashboard')
@section('title', 'Edit Module')
@section('header', 'Edit Module — '.$course->title)
@section('content')
<x-card>
    <form method="POST" action="{{ route('admin.courses.modules.update', [$course, $module]) }}" class="space-y-4">
        @csrf @method('PUT')
        <x-input name="title" label="Title" :value="$module->title" required />
        <div>
            <label class="block text-sm font-medium text-navy-800 mb-1.5">Description</label>
            <textarea name="description" rows="3" class="w-full rounded-lg border border-navy-200 px-3 py-2.5 text-sm">{{ old('description', $module->description) }}</textarea>
        </div>
        <x-input name="sort_order" type="number" label="Sort Order" :value="$module->sort_order" />
        <div class="flex items-center gap-2">
            <input type="hidden" name="is_published" value="0">
            <input type="checkbox" name="is_published" value="1" @checked($module->is_published) class="rounded">
            <label class="text-sm text-navy-800">Published</label>
        </div>
        <div class="flex gap-3">
            <x-button type="submit" variant="primary">Save Changes</x-button>
            <a href="{{ route('admin.courses.modules.index', $course) }}" class="px-4 py-2.5 rounded-lg border border-navy-200 text-sm text-navy-700 hover:bg-navy-50">Cancel</a>
        </div>
    </form>
</x-card>
@endsection