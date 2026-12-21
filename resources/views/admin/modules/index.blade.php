@extends('layouts.dashboard')
@section('title', 'Modules')
@section('header', 'Modules — '.$course->title)
@section('content')
<div class="flex justify-between mb-4">
    <a href="{{ route('admin.courses.index') }}" class="text-sm text-navy-600 hover:text-teal-600">← Back to Courses</a>
    <a href="{{ route('admin.courses.modules.create', $course) }}" class="bg-teal-500 hover:bg-teal-600 text-white text-sm font-semibold px-4 py-2 rounded-lg">+ New Module</a>
</div>

@if($modules->count())
    <div class="space-y-4">
        @foreach($modules as $module)
            <x-card>
                <div class="flex items-start justify-between gap-4">
                    <div class="flex-1">
                        <h3 class="font-semibold text-navy-900">{{ $module->title }}</h3>
                        <p class="text-xs text-navy-500 mt-1">{{ $module->lessons->count() }} lessons</p>
                    </div>
                    <div class="flex items-center gap-2 text-xs whitespace-nowrap">
                        <a href="{{ route('admin.courses.modules.lessons.index', [$course, $module]) }}" class="text-teal-600 hover:underline">Lessons</a>
                        <a href="{{ route('admin.courses.modules.edit', [$course, $module]) }}" class="text-teal-600 hover:underline">Edit</a>
                        <form method="POST" action="{{ route('admin.courses.modules.destroy', [$course, $module]) }}" onsubmit="return confirm('Delete module and all lessons?')" class="inline">
                            @csrf @method('DELETE')
                            <button class="text-red-600 hover:underline">Delete</button>
                        </form>
                    </div>
                </div>
                @if($module->lessons->count())
                    <ul class="mt-3 border-t border-navy-100 pt-3 space-y-2">
                        @foreach($module->lessons as $l)
                            <li class="flex items-center justify-between text-sm text-navy-700">
                                <span>{{ $l->title }} <span class="text-xs text-navy-400">({{ $l->type }})</span></span>
                                <a href="{{ route('admin.courses.modules.lessons.edit', [$course, $module, $l]) }}" class="text-xs text-teal-600 hover:underline">Edit</a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </x-card>
        @endforeach
    </div>
@else
    <x-card padding="p-10 text-center text-navy-500">No modules yet. Create the first one.</x-card>
@endif
@endsection