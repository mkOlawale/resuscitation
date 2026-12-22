@extends('layouts.dashboard')
@section('title', 'Instructors')
@section('header', 'Instructors')
@section('content')
<div class="flex justify-between mb-4">
    <p class="text-sm text-navy-600">{{ $instructors->total() }} instructors</p>
    <a href="{{ route('admin.instructors.create') }}" class="bg-teal-500 hover:bg-teal-600 text-white text-sm font-semibold px-4 py-2 rounded-lg">+ New Instructor</a>
</div>
<x-card padding="p-0">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-navy-50 text-navy-700">
                <tr>
                    <th class="text-left px-4 py-3">Name</th>
                    <th class="text-left px-4 py-3">Email</th>
                    <th class="text-left px-4 py-3">Courses</th>
                    <th class="text-right px-4 py-3">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-navy-100">
                @forelse($instructors as $i)
                    <tr>
                        <td class="px-4 py-3 font-medium text-navy-900">{{ $i->name }}</td>
                        <td class="px-4 py-3 text-navy-600">{{ $i->email }}</td>
                        <td class="px-4 py-3 text-navy-600">{{ $i->courses_as_instructor_count }}</td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a href="{{ route('admin.instructors.edit', $i) }}" class="text-xs text-teal-600 hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.instructors.destroy', $i) }}" class="inline ml-2" onsubmit="return confirm('Delete instructor?')">
                                @csrf @method('DELETE')
                                <button class="text-xs text-red-600 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-10 text-center text-navy-500">No instructors yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-card>
<div class="mt-4">{{ $instructors->links() }}</div>
@endsection