@extends('layouts.dashboard')
@section('title', 'Notifications')
@section('header', 'Send Announcement')
@section('content')
<x-card>
    <form method="POST" action="{{ route('admin.notifications.send') }}" class="space-y-4">
        @csrf
        @if($errors->any())
            <x-alert type="error"><ul class="list-disc pl-5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></x-alert>
        @endif
        <x-input name="title" label="Title" required />
        <div>
            <label class="block text-sm font-medium text-navy-800 mb-1.5">Message</label>
            <textarea name="message" rows="5" required class="w-full rounded-lg border border-navy-200 px-3 py-2.5 text-sm"></textarea>
        </div>
        <div>
            <label class="block text-sm font-medium text-navy-800 mb-1.5">Recipients</label>
            <select name="recipient_type" required class="w-full rounded-lg border border-navy-200 px-3 py-2.5 text-sm">
                <option value="all_students">All Students</option>
                <option value="instructors">All Instructors</option>
            </select>
        </div>
        <x-button type="submit" variant="primary">Send Announcement</x-button>
    </form>
</x-card>
@endsection