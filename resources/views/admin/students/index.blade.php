@extends('layouts.dashboard')
@section('title', 'Students')
@section('header', 'Students')
@section('content')
<form method="GET" class="flex gap-2 mb-4 max-w-xl">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name or email" class="flex-1 rounded-lg border border-navy-200 px-3 py-2 text-sm">
    <button type="submit" class="bg-navy-800 text-white text-sm font-semibold px-4 py-2 rounded-lg">Search</button>
</form>
<x-card padding="p-0">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-navy-50 text-navy-700">
                <tr>
                    <th class="text-left px-4 py-3">Name</th>
                    <th class="text-left px-4 py-3">Email</th>
                    <th class="text-left px-4 py-3">Enrollments</th>
                    <th class="text-left px-4 py-3">Joined</th>
                    <th class="text-right px-4 py-3">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-navy-100">
                @forelse($students as $s)
                    <tr>
                        <td class="px-4 py-3 font-medium text-navy-900">{{ $s->name }}</td>
                        <td class="px-4 py-3 text-navy-600">{{ $s->email }}</td>
                        <td class="px-4 py-3 text-navy-600">{{ $s->enrollments_count }}</td>
                        <td class="px-4 py-3 text-navy-500">{{ $s->created_at->format('M j, Y') }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.students.show', $s) }}" class="text-xs text-teal-600 hover:underline">View</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-10 text-center text-navy-500">No students found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-card>
<div class="mt-4">{{ $students->links() }}</div>
@endsection