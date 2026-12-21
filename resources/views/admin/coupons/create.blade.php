@extends('layouts.dashboard')
@section('title', 'New Coupon')
@section('header', 'New Coupon')
@section('content')
<x-card>
    <form method="POST" action="{{ route('admin.coupons.store') }}" class="space-y-4">
        @csrf
        @if($errors->any())
            <x-alert type="error"><ul class="list-disc pl-5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></x-alert>
        @endif
        <x-input name="code" label="Code" required />
        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-navy-800 mb-1.5">Type</label>
                <select name="type" class="w-full rounded-lg border border-navy-200 px-3 py-2.5 text-sm">
                    <option value="percentage">Percentage</option>
                    <option value="fixed">Fixed Amount</option>
                </select>
            </div>
            <x-input name="value" type="number" step="0.01" label="Value" required />
        </div>
        <x-input name="min_amount" type="number" step="0.01" label="Minimum Order (optional)" />
        <x-input name="max_uses" type="number" label="Max Uses (optional)" />
        <x-input name="expires_at" type="date" label="Expires At (optional)" />
        <div class="flex gap-3">
            <x-button type="submit" variant="primary">Create Coupon</x-button>
            <a href="{{ route('admin.coupons.index') }}" class="px-4 py-2.5 rounded-lg border border-navy-200 text-sm text-navy-700 hover:bg-navy-50">Cancel</a>
        </div>
    </form>
</x-card>
@endsection