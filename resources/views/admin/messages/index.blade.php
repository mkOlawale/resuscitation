@extends('layouts.dashboard')
@section('title', 'Contact Messages')
@section('header', 'Contact Messages')
@section('content')
<x-card padding="p-0">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-navy-50 text-navy-700">
                <tr>
                    <th class="text-left px-4 py-3">From</th>
                    <th class="text-left px-4 py-3">Subject</th>
                    <th class="text-left px-4 py-3">Received</th>
                    <th class="text-left px-4 py-3">Status</th>
                    <th class="text-right px-4 py-3">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-navy-100">
                @forelse($messages as $m)
                    <tr class="{{ $m->is_read ? '' : 'bg-teal-50/40' }}">
                        <td class="px-4 py-3">
                            <p class="font-medium text-navy-900">{{ $m->name }}</p>
                            <p class="text-xs text-navy-500">{{ $m->email }}</p>
                        </td>
                        <td class="px-4 py-3 text-navy-700">{{ $m->subject }}</td>
                        <td class="px-4 py-3 text-navy-500">{{ $m->created_at->diffForHumans() }}</td>
                        <td class="px-4 py-3">
                            @if($m->is_read)
                                <x-badge>Read</x-badge>
                            @else
                                <x-badge variant="info">New</x-badge>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a href="{{ route('admin.messages.show', $m) }}" class="text-xs text-teal-600 hover:underline">View</a>
                            <form method="POST" action="{{ route('admin.messages.destroy', $m) }}" class="inline ml-2" onsubmit="return confirm('Delete message?')">
                                @csrf @method('DELETE')
                                <button class="text-xs text-red-600 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-10 text-center text-navy-500">No messages.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-card>
<div class="mt-4">{{ $messages->links() }}</div>
@endsection