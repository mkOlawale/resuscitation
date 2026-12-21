@extends('layouts.dashboard')
@section('title', 'Lessons')
@section('header', 'Lessons — '.$module->title)
@section('content')
<div class="flex justify-between mb-4">
    <a href="{{ route('admin.courses.modules.index', $course) }}" class="text-sm text-navy-600 hover:text-teal-600">← Back to Modules</a>
    <a href="{{ route('admin.courses.modules.lessons.create', [$course, $module]) }}" class="bg-teal-500 hover:bg-teal-600 text-white text-sm font-semibold px-4 py-2 rounded-lg">+ New Lesson</a>
</div>

<x-card padding="p-0">
    @if($lessons->count())
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-navy-50 text-navy-700">
                    <tr>
                        <th class="text-left px-4 py-3">Order</th>
                        <th class="text-left px-4 py-3">Title</th>
                        <th class="text-left px-4 py-3">Type</th>
                        <th class="text-left px-4 py-3">Duration</th>
                        <th class="text-left px-4 py-3">Status</th>
                        <th class="text-right px-4 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-navy-100">
                    @foreach($lessons as $l)
                        <tr>
                            <td class="px-4 py-3 text-navy-500">{{ $l->sort_order }}</td>
                            <td class="px-4 py-3 font-medium text-navy-900">{{ $l->title }}</td>
                            <td class="px-4 py-3 text-navy-600">{{ ucfirst($l->type) }}</td>
                            <td class="px-4 py-3 text-navy-600">{{ $l->duration_minutes }}m</td>
                            <td class="px-4 py-3">
                                @if($l->is_published)
                                    <x-badge variant="success">Published</x-badge>
                                @else
                                    <x-badge variant="warning">Draft</x-badge>
                                @endif
                                @if($l->is_free_preview)
                                    <x-badge variant="info">Preview</x-badge>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <a href="{{ route('admin.courses.modules.lessons.edit', [$course, $module, $l]) }}" class="text-xs text-teal-600 hover:underline">Edit</a>
                                <form method="POST" action="{{ route('admin.courses.modules.lessons.destroy', [$course, $module, $l]) }}" class="inline ml-2" onsubmit="return confirm('Delete lesson?')">
                                    @csrf @method('DELETE')
                                    <button class="text-xs text-red-600 hover:underline">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="p-10 text-center text-navy-500">No lessons yet.</div>
    @endif
</x-card>
@endsection