@extends('layouts.dashboard')
@section('title', 'Certificate')
@section('header', 'Certificate: '.$certificate->certificate_number)
@section('content')
<a href="{{ route('admin.certificates.index') }}" class="text-sm text-navy-600 hover:text-teal-600">← Back to Certificates</a>

<x-card class="mt-4 mb-4">
    <div class="grid md:grid-cols-2 gap-4 text-sm">
        <div class="space-y-2">
            <p><strong class="text-navy-900">Recipient:</strong> {{ $certificate->user->name }} ({{ $certificate->user->email }})</p>
            <p><strong class="text-navy-900">Course:</strong> {{ $certificate->course->title }}</p>
            <p><strong class="text-navy-900">Certificate No.:</strong> <span class="font-mono">{{ $certificate->certificate_number }}</span></p>
            <p><strong class="text-navy-900">Verification Code:</strong> <span class="font-mono">{{ $certificate->verification_code }}</span></p>
            <p><strong class="text-navy-900">Issued:</strong> {{ $certificate->issued_at->format('F j, Y \a\t g:i A') }}</p>
        </div>
        <div class="space-y-2">
            <p><strong class="text-navy-900">Status:</strong>
                @if($certificate->is_revoked)
                    <x-badge variant="danger">Revoked</x-badge>
                @else
                    <x-badge variant="success">Active</x-badge>
                @endif
            </p>
            @if($certificate->is_revoked)
                <p><strong class="text-navy-900">Revoked at:</strong> {{ $certificate->revoked_at->format('F j, Y \a\t g:i A') }}</p>
                <p><strong class="text-navy-900">Reason:</strong> {{ $certificate->revoke_reason }}</p>
            @endif
        </div>
    </div>
</x-card>

@if($certificate->is_revoked)
    <x-card>
        <h3 class="font-semibold text-navy-900 mb-3">Restore Certificate</h3>
        <form method="POST" action="{{ route('admin.certificates.restore', $certificate) }}">
            @csrf
            <x-button type="submit" variant="secondary">Restore Certificate</x-button>
        </form>
    </x-card>
@else
    <x-card>
        <h3 class="font-semibold text-navy-900 mb-3">Revoke Certificate</h3>
        <p class="text-sm text-navy-600 mb-3">Revoking marks this certificate as invalid. The recipient will no longer be able to download it.</p>
        <form method="POST" action="{{ route('admin.certificates.revoke', $certificate) }}" class="space-y-3" onsubmit="return confirm('Revoke this certificate?')">
            @csrf
            <div>
                <label class="block text-sm font-medium text-navy-800 mb-1.5">Reason for revocation</label>
                <textarea name="reason" rows="2" required class="w-full rounded-lg border border-navy-200 px-3 py-2 text-sm" placeholder="e.g., Issued in error, Academic misconduct"></textarea>
            </div>
            <x-button type="submit" variant="danger">Revoke Certificate</x-button>
        </form>
    </x-card>
@endif
@endsection