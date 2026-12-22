@extends('layouts.dashboard')
@section('title', 'Certificates')
@section('header', 'Certificates')
@section('content')
<form method="GET" class="flex gap-2 mb-4 max-w-2xl">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by recipient, cert number, code" class="flex-1 rounded-lg border border-navy-200 px-3 py-2 text-sm">
    <select name="status" class="rounded-lg border border-navy-200 px-3 py-2 text-sm">
        <option value="">All status</option>
        <option value="active" @selected(request('status') === 'active')>Active</option>
        <option value="revoked" @selected(request('status') === 'revoked')>Revoked</option>
    </select>
    <button type="submit" class="bg-navy-800 text-white text-sm font-semibold px-4 py-2 rounded-lg">Filter</button>
</form>

<x-card padding="p-0">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-navy-50 text-navy-700">
                <tr>
                    <th class="text-left px-4 py-3">Certificate No.</th>
                    <th class="text-left px-4 py-3">Recipient</th>
                    <th class="text-left px-4 py-3">Course</th>
                    <th class="text-left px-4 py-3">Issued</th>
                    <th class="text-left px-4 py-3">Status</th>
                    <th class="text-right px-4 py-3">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-navy-100">
                @forelse($certificates as $c)
                    <tr>
                        <td class="px-4 py-3 font-mono text-navy-900">{{ $c->certificate_number }}</td>
                        <td class="px-4 py-3 text-navy-900">{{ $c->user->name }}</td>
                        <td class="px-4 py-3 text-navy-600">{{ Str::limit($c->course->title, 40) }}</td>
                        <td class="px-4 py-3 text-navy-600">{{ $c->issued_at->format('M j, Y') }}</td>
                        <td class="px-4 py-3">
                            @if($c->is_revoked)
                                <x-badge variant="danger">Revoked</x-badge>
                            @else
                                <x-badge variant="success">Active</x-badge>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a href="{{ route('admin.certificates.show', $c) }}" class="text-xs text-teal-600 hover:underline">Manage</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-10 text-center text-navy-500">No certificates issued yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-card>
<div class="mt-4">{{ $certificates->links() }}</div>
@endsection