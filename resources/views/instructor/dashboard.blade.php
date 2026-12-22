@extends('layouts.dashboard')
@section('title', 'Instructor Dashboard')
@section('header', 'Instructor Dashboard')
@section('content')
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <x-stat-card label="My Courses" :value="$stats['courses']" />
    <x-stat-card label="Published" :value="$stats['published']" />
    <x-stat-card label="Students" :value="$stats['students']" />
    <x-stat-card label="Enrollments" :value="$stats['enrollments']" />
</div>

<x-card class="mb-6">
    <div class="flex justify-between items-center mb-4">
        <h2 class="font-semibold text-navy-900">My Courses</h2>
        <a href="{{ route('instructor.courses.index') }}" class="text-sm text-teal-600 hover:underline">View all →</a>
    </div>
    <div class="space-y-2">
        @forelse($courses as $c)
            <div class="flex items-center justify-between py-2 border-b border-navy-100 last:border-0">
                <div>
                    <p class="font-medium text-navy-900">{{ $c->title }}</p>
                    <p class="text-xs text-navy-500">{{ $c->enrollments_count }} enrollments · {{ $c->is_published ? 'Published' : 'Draft' }}</p>
                </div>
                <a href="{{ route('instructor.courses.students', $c) }}" class="text-xs text-teal-600 hover:underline">Students</a>
            </div>
        @empty
            <p class="text-sm text-navy-500">No courses assigned to you yet.</p>
        @endforelse
    </div>
</x-card>

<x-card>
    <h2 class="font-semibold text-navy-900 mb-4">Recent Enrollments</h2>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="text-navy-600">
                <tr>
                    <th class="text-left py-2">Student</th>
                    <th class="text-left py-2">Course</th>
                    <th class="text-left py-2">Date</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-navy-100">
                @forelse($recentEnrollments as $e)
                    <tr>
                        <td class="py-2 text-navy-900">{{ $e->user->name }}</td>
                        <td class="py-2 text-navy-700">{{ $e->course->title }}</td>
                        <td class="py-2 text-navy-500">{{ $e->created_at->diffForHumans() }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="py-3 text-navy-500">No enrollments yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-card>
@endsection