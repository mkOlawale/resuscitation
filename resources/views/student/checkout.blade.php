@extends('layouts.dashboard')
@section('title', 'Checkout')
@section('header', 'Checkout')

@section('content')
<div class="max-w-2xl mx-auto">
    <x-card class="mb-6">
        <h2 class="font-semibold text-navy-900 mb-4">Order Summary</h2>
        <div class="flex items-start gap-4">
            @if($course->thumbnail_url)
                <img src="{{ $course->thumbnail_url }}" alt="{{ $course->title }}" class="w-20 h-20 rounded-lg object-cover">
            @endif
            <div class="flex-1">
                <h3 class="font-semibold text-navy-900">{{ $course->title }}</h3>
                <p class="text-sm text-navy-600">{{ $course->category->name }}</p>
            </div>
            <p class="font-bold text-navy-900">₦{{ number_format($course->price, 0) }}</p>
        </div>
    </x-card>

    <x-card>
        <form method="POST" action="{{ route('checkout.initiate', $course) }}" class="space-y-5">
            @csrf
            <div>
                <label class="block text-sm font-medium text-navy-800 mb-2">Payment Method</label>
                <div class="space-y-2">
                    <label class="flex items-center gap-3 p-3 rounded-lg border border-navy-200 cursor-pointer hover:bg-navy-50">
                        <input type="radio" name="provider" value="paystack" checked class="text-teal-500">
                        <span class="text-sm font-medium text-navy-900">Paystack</span>
                        <span class="text-xs text-navy-500 ml-auto">Cards, bank, USSD</span>
                    </label>
                    <label class="flex items-center gap-3 p-3 rounded-lg border border-navy-200 cursor-pointer hover:bg-navy-50">
                        <input type="radio" name="provider" value="flutterwave" class="text-teal-500">
                        <span class="text-sm font-medium text-navy-900">Flutterwave</span>
                        <span class="text-xs text-navy-500 ml-auto">Cards, mobile money</span>
                    </label>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-navy-800 mb-1.5">Coupon Code (optional)</label>
                <input type="text" name="coupon_code" value="{{ old('coupon_code') }}" placeholder="Enter code" class="w-full rounded-lg border border-navy-200 px-3 py-2.5 text-sm">
            </div>

            @if(session('error'))
                <x-alert type="error">{{ session('error') }}</x-alert>
            @endif

            <x-button type="submit" variant="primary" class="w-full">Proceed to Payment</x-button>
        </form>
    </x-card>

    <p class="mt-4 text-xs text-navy-500 text-center">Payments are processed securely by Paystack or Flutterwave. Your card details are never stored on our servers.</p>
</div>
@endsection