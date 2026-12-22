@extends('layouts.dashboard')
@section('title', 'Enrollments')
@section('header', 'Enrollments')
@section('content')
<form method="GET" class="flex gap-2 mb-4 max-w-3xl">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search student or course" class="flex-1 rounded-lg border border-navy-200 px-3 py-2 text-sm">
    <select name="course" class="rounded-lg border border-navy-200 px-3 py-2 text-sm">
        <option value="">All courses</option>
        @foreach($courses as $c)
            <option value="{{ $c->id }}" @selected((string)request('course') === (string)$c->id)>{{ $c->title }}</option>
        @endforeach
    </select>
    <button type="submit" class="bg-navy-800 text-white text-sm font-semibold px-4 py-2 rounded-lg">Filter</button>
    <a href="{{ route('admin.enrollments.create') }}" class="bg-teal-500 hover:bg-teal-600 text-white text-sm font-semibold px-4 py-2 rounded-lg whitespace-nowrap">+ Manual Enroll</a>
</form>
<x-card padding="p-0">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-navy-50 text-navy-700">
                <tr>
                    <th class="text-left px-4 py-3">Student</th>
                    <th class="text-left px-4 py-3">Course</th>
                    <th class="text-left px-4 py-3">Enrolled</th>
                    <th class="text-left px-4 py-3">Status</th>
                    <th class="text-right px-4 py-3">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-navy-100">
                @forelse($enrollments as $e)
                    <tr>
                        <td class="px-4 py-3">
                            <p class="font-medium text-navy-900">{{ $e->user->name }}</p>
                            <p class="text-xs text-navy-500">{{ $e->user->email }}</p>
                        </td>
                        <td class="px-4 py-3 text-navy-700">{{ $e->course->title }}</td>
                        <td class="px-4 py-3 text-navy-500">{{ $e->enrolled_at?->format('M j, Y') }}</td>
                        <td class="px-4 py-3">
                            @if($e->completed_at)
                                <x-badge variant="success">Completed</x-badge>
                            @else
                                <x-badge>In Progress</x-badge>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right">
                            <form method="POST" action="{{ route('admin.enrollments.destroy', $e) }}" onsubmit="return confirm('Remove enrollment?')" class="inline">
                                @csrf @method('DELETE')
                                <button class="text-xs text-red-600 hover:underline">Remove</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-10 text-center text-navy-500">No enrollments found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-card>
<div class="mt-4">{{ $enrollments->links() }}</div>
@endsection