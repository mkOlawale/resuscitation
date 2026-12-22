@extends('layouts.dashboard')
@section('title', 'Certificate')
@section('header', 'Certificate')
@section('content')
<x-card class="mb-4">
    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-navy-900">{{ $certificate->course->title }}</h2>
            <p class="mt-1 text-sm text-navy-600">Certificate of Completion</p>
            <div class="mt-4 space-y-1 text-sm text-navy-700">
                <p><strong>Recipient:</strong> {{ $certificate->user->name }}</p>
                <p><strong>Certificate No.:</strong> <span class="font-mono">{{ $certificate->certificate_number }}</span></p>
                <p><strong>Verification Code:</strong> <span class="font-mono">{{ $certificate->verification_code }}</span></p>
                <p><strong>Issued:</strong> {{ $certificate->issued_at->format('F j, Y') }}</p>
            </div>
        </div>
        <div class="flex gap-2">
            @if(!$certificate->is_revoked)
                <a href="{{ route('certificates.download', $certificate) }}" class="bg-teal-500 hover:bg-teal-600 text-white text-sm font-semibold px-5 py-2.5 rounded-lg">Download PDF</a>
            @else
                <x-badge variant="danger">Revoked</x-badge>
            @endif
        </div>
    </div>
    @if($certificate->is_revoked)
        <x-alert type="error" class="mt-4">
            This certificate has been revoked. Reason: {{ $certificate->revoke_reason }}
        </x-alert>
    @endif
</x-card>

<x-card>
    <h3 class="font-semibold text-navy-900 mb-4">Certificate Preview</h3>
    <div class="bg-navy-50 border-4 border-double border-navy-800 p-8 rounded-lg text-center">
        <div class="w-16 h-16 mx-auto rounded-full bg-navy-800 flex items-center justify-center text-white font-bold text-xl">AR</div>
        <p class="mt-3 font-bold text-navy-900 tracking-wider">ADVANCE RESUSCITATION ACADEMY</p>
        <p class="mt-6 text-xs uppercase tracking-widest text-navy-500">Certificate of Completion</p>
        <p class="mt-4 text-2xl font-bold italic text-navy-900">{{ $certificate->user->name }}</p>
        <p class="mt-2 text-sm text-navy-600">has successfully completed</p>
        <p class="mt-1 text-lg font-bold text-navy-900">{{ $certificate->course->title }}</p>
        <div class="mt-6 grid grid-cols-3 gap-4 text-xs text-navy-600">
            <div><p class="font-mono font-semibold text-navy-900">{{ $certificate->certificate_number }}</p><p class="text-[10px]">Certificate No.</p></div>
            <div><p class="font-semibold text-navy-900">{{ $certificate->issued_at->format('M j, Y') }}</p><p class="text-[10px]">Date Issued</p></div>
            <div><p class="font-mono font-semibold text-navy-900">{{ $certificate->verification_code }}</p><p class="text-[10px]">Verification</p></div>
        </div>
    </div>
</x-card>
@endsection