@extends('layouts.dashboard')

@section('title', 'Courses')
@section('header', 'Courses')

@section('content')
<div class="flex items-center justify-between mb-4">
    <form method="GET" class="flex gap-2 flex-1 max-w-2xl">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search courses" class="flex-1 rounded-lg border border-navy-200 px-3 py-2 text-sm">
        <select name="status" class="rounded-lg border border-navy-200 px-3 py-2 text-sm">
            <option value="">All status</option>
            <option value="published" @selected(request('status') === 'published')>Published</option>
            <option value="draft" @selected(request('status') === 'draft')>Draft</option>
            <option value="featured" @selected(request('status') === 'featured')>Featured</option>
        </select>
        <select name="category" class="rounded-lg border border-navy-200 px-3 py-2 text-sm">
            <option value="">All categories</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" @selected((string)request('category') === (string)$cat->id)>{{ $cat->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="bg-navy-800 text-white text-sm font-semibold px-4 py-2 rounded-lg">Filter</button>
    </form>
    <a href="{{ route('admin.courses.create') }}" class="bg-teal-500 hover:bg-teal-600 text-white text-sm font-semibold px-4 py-2 rounded-lg">+ New Course</a>
</div>

<x-card padding="p-0">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-navy-50 text-navy-700">
                <tr>
                    <th class="text-left px-4 py-3 font-semibold">Course</th>
                    <th class="text-left px-4 py-3 font-semibold hidden md:table-cell">Category</th>
                    <th class="text-left px-4 py-3 font-semibold hidden lg:table-cell">Price</th>
                    <th class="text-left px-4 py-3 font-semibold hidden lg:table-cell">Enrollments</th>
                    <th class="text-left px-4 py-3 font-semibold">Status</th>
                    <th class="text-right px-4 py-3 font-semibold">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-navy-100">
                @forelse($courses as $course)
                    <tr>
                        <td class="px-4 py-3">
                            <p class="font-medium text-navy-900">{{ $course->title }}</p>
                            <p class="text-xs text-navy-500">{{ $course->instructor->name ?? 'No instructor' }}</p>
                        </td>
                        <td class="px-4 py-3 hidden md:table-cell text-navy-600">{{ $course->category->name }}</td>
                        <td class="px-4 py-3 hidden lg:table-cell text-navy-600">
                            {{ $course->is_free ? 'Free' : '₦'.number_format($course->price, 0) }}
                        </td>
                        <td class="px-4 py-3 hidden lg:table-cell text-navy-600">{{ $course->enrollments_count }}</td>
                        <td class="px-4 py-3">
                            @if($course->is_published)
                                <x-badge variant="success">Published</x-badge>
                            @else
                                <x-badge variant="warning">Draft</x-badge>
                            @endif
                            @if($course->is_featured)
                                <x-badge variant="info">Featured</x-badge>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a href="{{ route('admin.courses.modules.index', $course) }}" class="text-xs text-navy-600 hover:text-teal-600">Modules</a>
                              <a href="{{ route('admin.courses.quizzes.index', $course) }}" class="ml-2 text-xs text-navy-600 hover:text-teal-600">Quizzes</a>
                            <a href="{{ route('admin.courses.preview', $course) }}" class="ml-2 text-xs text-navy-600 hover:text-teal-600">Preview</a>
                            <a href="{{ route('admin.courses.edit', $course) }}" class="ml-2 text-xs text-teal-600 hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.courses.destroy', $course) }}" class="inline ml-2" onsubmit="return confirm('Delete this course?')">
                                @csrf @method('DELETE')
                                <button class="text-xs text-red-600 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-10 text-center text-navy-500">No courses found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-card>

<div class="mt-4">{{ $courses->links() }}</div>
@endsection