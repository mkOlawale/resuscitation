@extends('layouts.dashboard')
@section('title', 'Quizzes')
@section('header', 'Quizzes — '.$course->title)
@section('content')
<div class="flex justify-between mb-4">
    <a href="{{ route('admin.courses.index') }}" class="text-sm text-navy-600 hover:text-teal-600">← Back to Courses</a>
    <a href="{{ route('admin.courses.quizzes.create', $course) }}" class="bg-teal-500 hover:bg-teal-600 text-white text-sm font-semibold px-4 py-2 rounded-lg">+ New Quiz</a>
</div>
<x-card padding="p-0">
    @if($quizzes->count())
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-navy-50 text-navy-700">
                    <tr>
                        <th class="text-left px-4 py-3">Title</th>
                        <th class="text-left px-4 py-3">Questions</th>
                        <th class="text-left px-4 py-3">Pass %</th>
                        <th class="text-left px-4 py-3">Attempts</th>
                        <th class="text-left px-4 py-3">Status</th>
                        <th class="text-right px-4 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-navy-100">
                    @foreach($quizzes as $q)
                        <tr>
                            <td class="px-4 py-3 font-medium text-navy-900">{{ $q->title }}</td>
                            <td class="px-4 py-3 text-navy-600">{{ $q->questions_count }}</td>
                            <td class="px-4 py-3 text-navy-600">{{ $q->pass_percentage }}%</td>
                            <td class="px-4 py-3 text-navy-600">{{ $q->attempts_count }}</td>
                            <td class="px-4 py-3">
                                @if($q->is_published)
                                    <x-badge variant="success">Published</x-badge>
                                @else
                                    <x-badge variant="warning">Draft</x-badge>
                                @endif
                                @if($q->is_final_exam)
                                    <x-badge variant="info">Final Exam</x-badge>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <a href="{{ route('admin.courses.quizzes.questions.index', [$course, $q]) }}" class="text-xs text-teal-600 hover:underline">Questions</a>
                                <a href="{{ route('admin.courses.quizzes.edit', [$course, $q]) }}" class="ml-2 text-xs text-teal-600 hover:underline">Edit</a>
                                <form method="POST" action="{{ route('admin.courses.quizzes.destroy', [$course, $q]) }}" class="inline ml-2" onsubmit="return confirm('Delete quiz?')">
                                    @csrf @method('DELETE')
                                    <button class="text-xs text-red-600 hover:underline">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="p-10 text-center text-navy-500">No quizzes yet.</div>
    @endif
</x-card>
@endsection