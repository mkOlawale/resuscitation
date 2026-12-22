@extends('layouts.dashboard')
@section('title', 'New Instructor')
@section('header', 'New Instructor')
@section('content')
<x-card>
    <form method="POST" action="{{ route('admin.instructors.store') }}" class="space-y-4">
        @csrf
        @if($errors->any())
            <x-alert type="error"><ul class="list-disc pl-5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></x-alert>
        @endif
        <x-input name="name" label="Full Name" required />
        <x-input name="email" type="email" label="Email" required />
        <x-input name="password" type="password" label="Password (min 8)" required />
        <x-input name="designation" label="Designation" />
        <x-input name="institution" label="Institution" />
        <x-input name="phone" label="Phone" />
        <div class="flex gap-3">
            <x-button type="submit" variant="primary">Create Instructor</x-button>
            <a href="{{ route('admin.instructors.index') }}" class="px-4 py-2.5 rounded-lg border border-navy-200 text-sm text-navy-700 hover:bg-navy-50">Cancel</a>
        </div>
    </form>
</x-card>
@endsection