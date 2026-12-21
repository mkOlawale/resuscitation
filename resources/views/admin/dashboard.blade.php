@extends('layouts.dashboard')

@section('title', 'Admin Dashboard')
@section('header', 'Overview')

@section('content')
<div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4">
    <x-stat-card label="Students" :value="$stats['students']" />
    <x-stat-card label="Instructors" :value="$stats['instructors']" />
    <x-stat-card label="Courses" :value="$stats['courses']" />
    <x-stat-card label="Published" :value="$stats['published']" />
    <x-stat-card label="Enrollments" :value="$stats['enrollments']" />
    <x-stat-card label="Categories" :value="$stats['categories']" />
</div>

<div class="grid lg:grid-cols-2 gap-6 mt-6">
    <x-card>
        <h2 class="font-semibold text-navy-900 mb-4">Recent Courses</h2>
        <ul class="divide-y divide-navy-100">
            @forelse($recentCourses as $c)
                <li class="py-3 flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-navy-900">{{ $c->title }}</p>
                        <p class="text-xs text-navy-500">{{ $c->category->name }}</p>
                    </div>
                    <a href="{{ route('admin.courses.edit', $c) }}" class="text-xs text-teal-600 hover:underline">Edit</a>
                </li>
            @empty
                <li class="py-3 text-sm text-navy-500">No courses yet.</li>
            @endforelse
        </ul>
    </x-card>

    <x-card>
        <h2 class="font-semibold text-navy-900 mb-4">Recent Users</h2>
        <ul class="divide-y divide-navy-100">
            @forelse($recentUsers as $u)
                <li class="py-3 flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-navy-900">{{ $u->name }}</p>
                        <p class="text-xs text-navy-500">{{ $u->email }}</p>
                    </div>
                    <span class="text-xs text-navy-500">{{ $u->created_at->diffForHumans() }}</span>
                </li>
            @empty
                <li class="py-3 text-sm text-navy-500">No users yet.</li>
            @endforelse
        </ul>
    </x-card>
</div>
@endsection