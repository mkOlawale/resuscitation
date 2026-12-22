@extends('layouts.dashboard')
@section('title', 'My Certificates')
@section('header', 'My Certificates')
@section('content')
@if($certificates->count())
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($certificates as $cert)
            <div class="bg-white rounded-xl border border-navy-100 overflow-hidden">
                <div class="bg-gradient-to-br from-navy-800 to-navy-900 p-6 text-white relative">
                    <div class="absolute top-3 right-3 text-3xl opacity-20">🎓</div>
                    <p class="text-xs uppercase tracking-wider text-teal-300">Certificate</p>
                    <h3 class="mt-1 font-semibold">{{ Str::limit($cert->course->title, 50) }}</h3>
                    <p class="mt-3 text-xs text-navy-300">{{ $cert->certificate_number }}</p>
                </div>
                <div class="p-4">
                    <p class="text-xs text-navy-500">Issued {{ $cert->issued_at->format('M j, Y') }}</p>
                    @if($cert->is_revoked)
                        <x-badge variant="danger" class="mt-2">Revoked</x-badge>
                    @endif
                    <div class="mt-3 flex gap-2">
                        <a href="{{ route('certificates.show', $cert) }}" class="flex-1 text-center bg-navy-800 hover:bg-navy-900 text-white text-xs font-semibold px-3 py-2 rounded-lg">View</a>
                        @if(!$cert->is_revoked)
                            <a href="{{ route('certificates.download', $cert) }}" class="flex-1 text-center border border-navy-200 hover:bg-navy-50 text-xs font-semibold px-3 py-2 rounded-lg text-navy-700">PDF</a>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <div class="mt-6">{{ $certificates->links() }}</div>
@else
    <x-card padding="p-10 text-center">
        <p class="text-navy-600">You haven't earned any certificates yet.</p>
        <p class="mt-2 text-sm text-navy-500">Complete a course to receive your certificate.</p>
        <a href="{{ route('dashboard') }}" class="mt-4 inline-block text-teal-600 font-semibold text-sm">Back to Learning</a>
    </x-card>
@endif
@endsection