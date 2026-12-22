@extends('layouts.dashboard')
@section('title', 'Message')
@section('header', 'Message: '.$message->subject)
@section('content')
<a href="{{ route('admin.messages.index') }}" class="text-sm text-navy-600 hover:text-teal-600">← Back to Messages</a>
<x-card class="mt-4">
    <div class="border-b border-navy-100 pb-4 mb-4">
        <p class="text-sm"><strong>From:</strong> {{ $message->name }} &lt;{{ $message->email }}&gt;</p>
        <p class="text-sm"><strong>Received:</strong> {{ $message->created_at->format('F j, Y \a\t g:i A') }}</p>
    </div>
    <h3 class="font-semibold text-navy-900 mb-2">{{ $message->subject }}</h3>
    <p class="text-sm text-navy-700 whitespace-pre-wrap">{{ $message->message }}</p>
</x-card>
@endsection