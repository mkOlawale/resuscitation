@extends('layouts.dashboard')
@section('title', 'Payments')
@section('header', 'Payments')
@section('content')
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <x-stat-card label="Total Revenue" :value="'₦'.number_format($stats['total'])" />
    <x-stat-card label="Successful" :value="$stats['count']" />
    <x-stat-card label="Pending" :value="$stats['pending']" />
    <x-stat-card label="Failed" :value="$stats['failed']" />
</div>

<form method="GET" class="flex gap-2 mb-4 max-w-3xl">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Reference, name or email" class="flex-1 rounded-lg border border-navy-200 px-3 py-2 text-sm">
    <select name="status" class="rounded-lg border border-navy-200 px-3 py-2 text-sm">
        <option value="">All status</option>
        <option value="success" @selected(request('status') === 'success')>Success</option>
        <option value="pending" @selected(request('status') === 'pending')>Pending</option>
        <option value="failed" @selected(request('status') === 'failed')>Failed</option>
        <option value="refunded" @selected(request('status') === 'refunded')>Refunded</option>
    </select>
    <select name="provider" class="rounded-lg border border-navy-200 px-3 py-2 text-sm">
        <option value="">All providers</option>
        <option value="paystack" @selected(request('provider') === 'paystack')>Paystack</option>
        <option value="flutterwave" @selected(request('provider') === 'flutterwave')>Flutterwave</option>
    </select>
    <button type="submit" class="bg-navy-800 text-white text-sm font-semibold px-4 py-2 rounded-lg">Filter</button>
</form>

<x-card padding="p-0">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-navy-50 text-navy-700">
                <tr>
                    <th class="text-left px-4 py-3">Reference</th>
                    <th class="text-left px-4 py-3">Student</th>
                    <th class="text-left px-4 py-3">Course</th>
                    <th class="text-left px-4 py-3">Amount</th>
                    <th class="text-left px-4 py-3">Provider</th>
                    <th class="text-left px-4 py-3">Status</th>
                    <th class="text-right px-4 py-3">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-navy-100">
                @forelse($payments as $p)
                    <tr>
                        <td class="px-4 py-3 font-mono text-xs text-navy-900">{{ $p->reference }}</td>
                        <td class="px-4 py-3 text-navy-700">{{ $p->user->name }}</td>
                        <td class="px-4 py-3 text-navy-600">{{ Str::limit($p->course->title, 30) }}</td>
                        <td class="px-4 py-3 text-navy-900 font-semibold">₦{{ number_format($p->amount, 0) }}</td>
                        <td class="px-4 py-3 text-navy-600">{{ ucfirst($p->provider) }}</td>
                        <td class="px-4 py-3">
                            @switch($p->status)
                                @case('success') <x-badge variant="success">Success</x-badge> @break
                                @case('pending') <x-badge variant="warning">Pending</x-badge> @break
                                @case('failed') <x-badge variant="danger">Failed</x-badge> @break
                                @case('refunded') <x-badge variant="info">Refunded</x-badge> @break
                            @endswitch
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.payments.show', $p) }}" class="text-xs text-teal-600 hover:underline">View</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-10 text-center text-navy-500">No payments yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-card>
<div class="mt-4">{{ $payments->links() }}</div>
@endsection