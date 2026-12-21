@extends('layouts.dashboard')
@section('title', 'Coupons')
@section('header', 'Coupons')
@section('content')
<div class="flex justify-between mb-4">
    <p class="text-sm text-navy-600">{{ $coupons->total() }} coupons</p>
    <a href="{{ route('admin.coupons.create') }}" class="bg-teal-500 hover:bg-teal-600 text-white text-sm font-semibold px-4 py-2 rounded-lg">+ New Coupon</a>
</div>
<x-card padding="p-0">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-navy-50 text-navy-700">
                <tr>
                    <th class="text-left px-4 py-3">Code</th>
                    <th class="text-left px-4 py-3">Type</th>
                    <th class="text-left px-4 py-3">Value</th>
                    <th class="text-left px-4 py-3">Used</th>
                    <th class="text-left px-4 py-3">Status</th>
                    <th class="text-right px-4 py-3">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-navy-100">
                @forelse($coupons as $c)
                    <tr>
                        <td class="px-4 py-3 font-mono font-semibold text-navy-900">{{ $c->code }}</td>
                        <td class="px-4 py-3 text-navy-600">{{ ucfirst($c->type) }}</td>
                        <td class="px-4 py-3 text-navy-600">{{ $c->type === 'percentage' ? $c->value.'%' : '₦'.number_format($c->value, 0) }}</td>
                        <td class="px-4 py-3 text-navy-600">{{ $c->used_count }}{{ $c->max_uses ? ' / '.$c->max_uses : '' }}</td>
                        <td class="px-4 py-3">
                            @if($c->isValid())
                                <x-badge variant="success">Active</x-badge>
                            @else
                                <x-badge variant="danger">Inactive</x-badge>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a href="{{ route('admin.coupons.edit', $c) }}" class="text-xs text-teal-600 hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.coupons.destroy', $c) }}" class="inline ml-2" onsubmit="return confirm('Delete coupon?')">
                                @csrf @method('DELETE')
                                <button class="text-xs text-red-600 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-10 text-center text-navy-500">No coupons yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-card>
<div class="mt-4">{{ $coupons->links() }}</div>
@endsection