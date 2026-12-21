@extends('layouts.dashboard')

@section('title', 'Dashboard')
@section('header', 'Overview')

@section('content')
<div class="grid md:grid-cols-3 gap-6">
    <x-stat-card label="Enrolled Courses" value="0" />
    <x-stat-card label="Completed Lessons" value="0" />
    <x-stat-card label="Certificates" value="0" />
</div>

<x-card class="mt-6">
    <p class="text-sm text-navy-600">Welcome, {{ auth()->user()->name }}. Your learning dashboard is ready.</p>
</x-card>
@endsection