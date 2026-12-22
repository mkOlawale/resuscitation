@extends('layouts.dashboard')
@section('title', 'Reviews')
@section('header', 'Reviews')
@section('content')
<x-card padding="p-0">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-navy-50 text-navy-700">
                <tr>
                    <th class="text-left px-4 py-3">Course</th>
                    <th class="text-left px-4 py-3">Student</th>
                    <th class="text-left px-4 py-3">Rating</th>
                    <th class="text-left px-4 py-3">Review</th>
                    <th class="text-left px-4 py-3">Status</th>
                    <th class="text-right px-4 py-3">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-navy-100">
                @forelse($reviews as $r)
                    <tr>
                        <td class="px-4 py-3 text-navy-900">{{ Str::limit($r->course->title, 30) }}</td>
                        <td class="px-4 py-3 text-navy-700">{{ $r->user->name }}</td>
                        <td class="px-4 py-3 text-amber-500">{{ str_repeat('★', $r->rating) }}</td>
                        <td class="px-4 py-3 text-navy-600">{{ Str::limit($r->review, 60) }}</td>
                        <td class="px-4 py-3">
                            @if($r->is_approved)
                                <x-badge variant="success">Approved</x-badge>
                            @else
                                <x-badge variant="warning">Pending</x-badge>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            @if(!$r->is_approved)
                                <form method="POST" action="{{ route('admin.reviews.approve', $r) }}" class="inline">
                                    @csrf
                                    <button class="text-xs text-teal-600 hover:underline">Approve</button>
                                </form>
                            @else
                                <form method="POST" action="{{ route('admin.reviews.reject', $r) }}" class="inline">
                                    @csrf
                                    <button class="text-xs text-navy-600 hover:underline">Unapprove</button>
                                </form>
                            @endif
                            <form method="POST" action="{{ route('admin.reviews.destroy', $r) }}" class="inline ml-2" onsubmit="return confirm('Delete review?')">
                                @csrf @method('DELETE')
                                <button class="text-xs text-red-600 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-10 text-center text-navy-500">No reviews yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-card>
<div class="mt-4">{{ $reviews->links() }}</div>
@endsection