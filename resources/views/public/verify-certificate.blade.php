@extends('layouts.public')
@section('title', 'Verify Certificate — Advance Resuscitation Academy')
@section('content')
<div class="bg-white border-b border-navy-100">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10 text-center">
        <h1 class="text-3xl font-bold text-navy-900">Verify a Certificate</h1>
        <p class="mt-2 text-navy-600">Enter a certificate number or verification code to verify authenticity.</p>
    </div>
</div>

<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <x-card class="mb-6">
        <form method="POST" action="{{ route('certificates.verify.submit') }}" class="flex gap-2">
            @csrf
            <input type="text" name="query" value="{{ $query ?? '' }}" placeholder="Certificate No. or Verification Code" required
                   class="flex-1 rounded-lg border border-navy-200 px-4 py-2.5 text-sm">
            <x-button type="submit" variant="primary">Verify</x-button>
        </form>
    </x-card>

    @if(isset($certificate))
        @if($certificate)
            <x-card>
                @if($certificate->is_revoked)
                    <x-alert type="error" class="mb-4">
                        <strong>Certificate Revoked.</strong> This certificate has been revoked and is no longer valid.
                        @if($certificate->revoked_at)<br>Revoked on: {{ $certificate->revoked_at->format('F j, Y') }}@endif
                    </x-alert>
                @else
                    <x-alert type="success" class="mb-4">
                        <strong>✓ Valid Certificate.</strong> This certificate is genuine and currently valid.
                    </x-alert>
                @endif

                <div class="space-y-2 text-sm text-navy-700">
                    <p><strong>Recipient:</strong> {{ $certificate->user->name }}</p>
                    <p><strong>Course:</strong> {{ $certificate->course->title }}</p>
                    <p><strong>Category:</strong> {{ $certificate->course->category->name ?? '—' }}</p>
                    <p><strong>Certificate No.:</strong> <span class="font-mono">{{ $certificate->certificate_number }}</span></p>
                    <p><strong>Verification Code:</strong> <span class="font-mono">{{ $certificate->verification_code }}</span></p>
                    <p><strong>Issued:</strong> {{ $certificate->issued_at->format('F j, Y') }}</p>
                </div>
            </x-card>
        @else
            <x-card>
                <x-alert type="error">
                    <strong>Not Found.</strong> No certificate matches "{{ $query }}". Please check the number and try again.
                </x-alert>
            </x-card>
        @endif
    @endif

    <div class="mt-8 text-center text-xs text-navy-500">
        <p>Certificates reflect completion of training. They are not professional licences or clinical credentials unless explicitly stated.</p>
    </div>
</div>
@endsection