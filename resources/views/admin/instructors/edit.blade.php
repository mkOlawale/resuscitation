@extends('layouts.dashboard')
@section('title', 'Edit Instructor')
@section('header', 'Edit Instructor: '.$instructor->name)
@section('content')
<x-card>
    <form method="POST" action="{{ route('admin.instructors.update', $instructor) }}" class="space-y-4">
        @csrf @method('PUT')
        @if($errors->any())
            <x-alert type="error"><ul class="list-disc pl-5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></x-alert>
        @endif
        <x-input name="name" label="Full Name" :value="$instructor->name" required />
        <x-input name="email" type="email" label="Email" :value="$instructor->email" required />
        <x-input name="password" type="password" label="New Password (leave blank to keep current)" />
        <x-input name="designation" label="Designation" :value="$instructor->designation" />
        <x-input name="institution" label="Institution" :value="$instructor->institution" />
        <x-input name="phone" label="Phone" :value="$instructor->phone" />
        <div class="flex gap-3">
            <x-button type="submit" variant="primary">Save Changes</x-button>
            <a href="{{ route('admin.instructors.index') }}" class="px-4 py-2.5 rounded-lg border border-navy-200 text-sm text-navy-700 hover:bg-navy-50">Cancel</a>
        </div>
    </form>
</x-card>
@endsection