@extends('layouts.dashboard')
@section('title', 'Reports')
@section('header', 'Reports & Analytics')
@section('content')
<form method="GET" class="flex gap-2 mb-6 max-w-xl">
    <input type="date" name="from" value="{{ $from->format('Y-m-d') }}" class="rounded-lg border border-navy-200 px-3 py-2 text-sm">
    <input type="date" name="to" value="{{ $to->format('Y-m-d') }}" class="rounded-lg border border-navy-200 px-3 py-2 text-sm">
    <button type="submit" class="bg-navy-800 text-white text-sm font-semibold px-4 py-2 rounded-lg">Apply</button>
</form>

<div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
    <x-stat-card label="New Students" :value="$stats['new_students']" />
    <x-stat-card label="Enrollments" :value="$stats['new_enrollments']" />
    <x-stat-card label="Completions" :value="$stats['completions']" />
    <x-stat-card label="Revenue" :value="'₦'.number_format($stats['revenue'])" />
    <x-stat-card label="Certificates" :value="$stats['certificates']" />
</div>

<x-card class="mb-6">
    <h3 class="font-semibold text-navy-900 mb-3">Top Courses</h3>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="text-navy-600">
                <tr>
                    <th class="text-left py-2">Course</th>
                    <th class="text-left py-2">Enrollments</th>
                    <th class="text-left py-2">Revenue</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-navy-100">
                @foreach($topCourses as $c)
                    <tr>
                        <td class="py-2 text-navy-900">{{ $c->title }}</td>
                        <td class="py-2 text-navy-600">{{ $c->enrollments_count }}</td>
                        <td class="py-2 text-navy-600">₦{{ number_format($c->revenue ?? 0, 0) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-card>

<div class="grid lg:grid-cols-2 gap-6">
    <x-card>
        <h3 class="font-semibold text-navy-900 mb-3">Enrollment Trend</h3>
        @if($enrollmentTrend->count())
            <div class="space-y-1 text-sm">
                @foreach($enrollmentTrend as $row)
                    <div class="flex items-center gap-2">
                        <span class="w-24 text-navy-600">{{ $row->date }}</span>
                        <div class="flex-1 bg-navy-100 rounded h-4 overflow-hidden">
                            <div class="bg-teal-500 h-full" style="width: {{ ($row->count / $enrollmentTrend->max('count')) * 100 }}%"></div>
                        </div>
                        <span class="text-navy-900 font-semibold w-8 text-right">{{ $row->count }}</span>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-sm text-navy-500">No data in range.</p>
        @endif
    </x-card>

    <x-card>
        <h3 class="font-semibold text-navy-900 mb-3">Revenue Trend</h3>
        @if($revenueTrend->count())
            <div class="space-y-1 text-sm">
                @foreach($revenueTrend as $row)
                    <div class="flex items-center gap-2">
                        <span class="w-24 text-navy-600">{{ $row->date }}</span>
                        <div class="flex-1 bg-navy-100 rounded h-4 overflow-hidden">
                            <div class="bg-navy-800 h-full" style="width: {{ ($row->total / $revenueTrend->max('total')) * 100 }}%"></div>
                        </div>
                        <span class="text-navy-900 font-semibold text-right whitespace-nowrap">₦{{ number_format($row->total, 0) }}</span>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-sm text-navy-500">No data in range.</p>
        @endif
    </x-card>
</div>
@endsection