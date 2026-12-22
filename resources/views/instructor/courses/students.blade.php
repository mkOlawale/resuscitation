@extends('layouts.dashboard')
@section('title', 'Students')
@section('header', 'Students — '.$course->title)
@section('content')
<a href="{{ route('instructor.courses.index') }}" class="text-sm text-navy-600 hover:text-teal-600">← Back to Courses</a>

<x-card padding="p-0" class="mt-4">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-navy-50 text-navy-700">
                <tr>
                    <th class="text-left px-4 py-3">Student</th>
                    <th class="text-left px-4 py-3">Email</th>
                    <th class="text-left px-4 py-3">Enrolled</th>
                    <th class="text-left px-4 py-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-navy-100">
                @forelse($enrollments as $e)
                    <tr>
                        <td class="px-4 py-3 font-medium text-navy-900">{{ $e->user->name }}</td>
                        <td class="px-4 py-3 text-navy-600">{{ $e->user->email }}</td>
                        <td class="px-4 py-3 text-navy-500">{{ $e->enrolled_at?->format('M j, Y') }}</td>
                        <td class="px-4 py-3">
                            @if($e->completed_at)
                                <x-badge variant="success">Completed</x-badge>
                            @else
                                <x-badge>In Progress</x-badge>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-10 text-center text-navy-500">No students enrolled yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-card>
<div class="mt-4">{{ $enrollments->links() }}</div>
@endsection