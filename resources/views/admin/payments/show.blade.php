@extends('layouts.dashboard')
@section('title', 'Payment Details')
@section('header', 'Payment: '.$payment->reference)
@section('content')
<a href="{{ route('admin.payments.index') }}" class="text-sm text-navy-600 hover:text-teal-600">← Back to Payments</a>

<x-card class="mt-4">
    <div class="grid md:grid-cols-2 gap-4 text-sm">
        <div class="space-y-2">
            <p><strong class="text-navy-900">Reference:</strong> <span class="font-mono">{{ $payment->reference }}</span></p>
            <p><strong class="text-navy-900">Student:</strong> {{ $payment->user->name }} ({{ $payment->user->email }})</p>
            <p><strong class="text-navy-900">Course:</strong> {{ $payment->course->title }}</p>
            <p><strong class="text-navy-900">Amount:</strong> ₦{{ number_format($payment->amount, 2) }}</p>
        </div>
        <div class="space-y-2">
            <p><strong class="text-navy-900">Provider:</strong> {{ ucfirst($payment->provider) }}</p>
            <p><strong class="text-navy-900">Status:</strong> {{ ucfirst($payment->status) }}</p>
            <p><strong class="text-navy-900">Gateway ID:</strong> {{ $payment->gateway_transaction_id ?? '—' }}</p>
            <p><strong class="text-navy-900">Paid:</strong> {{ $payment->paid_at?->format('F j, Y \a\t g:i A') ?? '—' }}</p>
        </div>
    </div>

    @if($payment->status === 'success')
        <form method="POST" action="{{ route('admin.payments.refund', $payment) }}" class="mt-6" onsubmit="return confirm('Mark this payment as refunded?')">
            @csrf
            <x-button type="submit" variant="danger">Mark as Refunded</x-button>
        </form>
    @endif
</x-card>
@endsection