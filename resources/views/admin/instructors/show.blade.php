@extends('layouts.dashboard')
@section('title', 'Student Details')
@section('header', 'Student: '.$student->name)
@section('content')
<a href="{{ route('admin.students.index') }}" class="text-sm text-navy-600 hover:text-teal-600">← Back to Students</a>

<x-card class="mt-4 mb-4">
    <div class="grid md:grid-cols-2 gap-4 text-sm">
        <div>
            <p><strong class="text-navy-900">Name:</strong> {{ $student->name }}</p>
            <p><strong class="text-navy-900">Email:</strong> {{ $student->email }}</p>
            <p><strong class="text-navy-900">Phone:</strong> {{ $student->phone ?? '—' }}</p>
            <p><strong class="text-navy-900">Country:</strong> {{ $student->country ?? '—' }}</p>
        </div>
        <div>
            <p><strong class="text-navy-900">Designation:</strong> {{ $student->designation ?? '—' }}</p>
            <p><strong class="text-navy-900">Institution:</strong> {{ $student->institution ?? '—' }}</p>
            <p><strong class="text-navy-900">Joined:</strong> {{ $student->created_at->format('F j, Y') }}</p>
            <p><strong class="text-navy-900">Enrollments:</strong> {{ $student->enrollments_count }}</p>
        </div>
    </div>
</x-card>

<x-card padding="p-0">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-navy-50 text-navy-700">
                <tr>
                    <th class="text-left px-4 py-3">Course</th>
                    <th class="text-left px-4 py-3">Enrolled</th>
                    <th class="text-left px-4 py-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-navy-100">
                @forelse($enrollments as $e)
                    <tr>
                        <td class="px-4 py-3 text-navy-900">{{ $e->course->title }}</td>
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
                    <tr><td colspan="3" class="px-4 py-6 text-center text-navy-500">No enrollments.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-card>
@endsection