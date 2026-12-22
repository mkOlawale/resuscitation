@extends('layouts.dashboard')
@section('title', 'My Courses')
@section('header', 'My Courses')
@section('content')
<x-card padding="p-0">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-navy-50 text-navy-700">
                <tr>
                    <th class="text-left px-4 py-3">Course</th>
                    <th class="text-left px-4 py-3">Category</th>
                    <th class="text-left px-4 py-3">Enrollments</th>
                    <th class="text-left px-4 py-3">Status</th>
                    <th class="text-right px-4 py-3">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-navy-100">
                @forelse($courses as $c)
                    <tr>
                        <td class="px-4 py-3 font-medium text-navy-900">{{ $c->title }}</td>
                        <td class="px-4 py-3 text-navy-600">{{ $c->category->name }}</td>
                        <td class="px-4 py-3 text-navy-600">{{ $c->enrollments_count }}</td>
                        <td class="px-4 py-3">
                            @if($c->is_published)
                                <x-badge variant="success">Published</x-badge>
                            @else
                                <x-badge variant="warning">Draft</x-badge>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('instructor.courses.students', $c) }}" class="text-xs text-teal-600 hover:underline">View Students</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-10 text-center text-navy-500">No courses yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-card>
<div class="mt-4">{{ $courses->links() }}</div>
@endsection