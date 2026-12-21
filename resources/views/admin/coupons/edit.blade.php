@extends('layouts.dashboard')
@section('title', 'Edit Coupon')
@section('header', 'Edit Coupon')
@section('content')
<x-card>
    <form method="POST" action="{{ route('admin.coupons.update', $coupon) }}" class="space-y-4">
        @csrf @method('PUT')
        <x-input name="code" label="Code" :value="$coupon->code" required />
        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-navy-800 mb-1.5">Type</label>
                <select name="type" class="w-full rounded-lg border border-navy-200 px-3 py-2.5 text-sm">
                    <option value="percentage" @selected($coupon->type === 'percentage')>Percentage</option>
                    <option value="fixed" @selected($coupon->type === 'fixed')>Fixed Amount</option>
                </select>
            </div>
            <x-input name="value" type="number" step="0.01" label="Value" :value="$coupon->value" required />
        </div>
        <x-input name="min_amount" type="number" step="0.01" label="Minimum Order" :value="$coupon->min_amount" />
        <x-input name="max_uses" type="number" label="Max Uses" :value="$coupon->max_uses" />
        <x-input name="expires_at" type="date" label="Expires At" :value="$coupon->expires_at?->format('Y-m-d')" />
        <label class="flex items-center gap-2 text-sm text-navy-800">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" value="1" @checked($coupon->is_active) class="rounded">
            Active
        </label>
        <div class="flex gap-3">
            <x-button type="submit" variant="primary">Save Changes</x-button>
            <a href="{{ route('admin.coupons.index') }}" class="px-4 py-2.5 rounded-lg border border-navy-200 text-sm text-navy-700 hover:bg-navy-50">Cancel</a>
        </div>
    </form>
</x-card>
@endsection