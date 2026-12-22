@extends('layouts.dashboard')
@section('title', $quiz->title)
@section('header', $quiz->title)
@section('content')
<x-card class="mb-6">
    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-navy-900">{{ $quiz->title }}</h2>
            @if($quiz->instructions)
                <p class="mt-2 text-sm text-navy-600">{{ $quiz->instructions }}</p>
            @endif
            <div class="mt-4 flex flex-wrap gap-3 text-sm text-navy-600">
                <span><strong>{{ $questionCount }}</strong> questions</span>
                <span><strong>{{ $quiz->pass_percentage }}%</strong> to pass</span>
                @if($quiz->time_limit_minutes)<span><strong>{{ $quiz->time_limit_minutes }}</strong> min limit</span>@endif
                @if($quiz->max_attempts)<span>Max <strong>{{ $quiz->max_attempts }}</strong> attempts</span>@endif
            </div>
        </div>
        <div class="flex-shrink-0">
            @if($canAttempt['allowed'])
                <form method="POST" action="{{ route('quizzes.start', [$course, $quiz]) }}">
                    @csrf
                    <x-button type="submit" variant="primary">Start Attempt</x-button>
                </form>
            @else
                <x-badge variant="warning">{{ $canAttempt['reason'] }}</x-badge>
            @endif
        </div>
    </div>
</x-card>

<x-card>
    <h3 class="font-semibold text-navy-900 mb-3">Attempt History</h3>
    @if($attempts->count())
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="text-navy-600">
                    <tr>
                        <th class="text-left py-2">#</th>
                        <th class="text-left py-2">Score</th>
                        <th class="text-left py-2">Percentage</th>
                        <th class="text-left py-2">Result</th>
                        <th class="text-left py-2">Submitted</th>
                        <th class="text-right py-2">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-navy-100">
                    @foreach($attempts as $a)
                        <tr>
                            <td class="py-2 text-navy-700">{{ $a->attempt_number }}</td>
                            <td class="py-2 text-navy-700">{{ $a->score }} / {{ $a->total_marks }}</td>
                            <td class="py-2 text-navy-700">{{ $a->percentage }}%</td>
                            <td class="py-2">
                                @if(!$a->is_graded)
                                    <x-badge variant="warning">Pending grading</x-badge>
                                @elseif($a->is_passed)
                                    <x-badge variant="success">Passed</x-badge>
                                @else
                                    <x-badge variant="danger">Failed</x-badge>
                                @endif
                            </td>
                            <td class="py-2 text-navy-600">{{ $a->submitted_at?->diffForHumans() ?? '—' }}</td>
                            <td class="py-2 text-right">
                                @if($a->submitted_at)
                                    <a href="{{ route('quizzes.result', [$course, $quiz, $a]) }}" class="text-xs text-teal-600 hover:underline">View</a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p class="text-sm text-navy-500">No attempts yet.</p>
    @endif
</x-card>
@endsection