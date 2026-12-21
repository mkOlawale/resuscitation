@extends('layouts.public')

@section('title', 'Learning Paths — Advance Resuscitation Academy')

@section('content')
<div class="bg-white border-b border-navy-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <h1 class="text-3xl font-bold text-navy-900">Learning Paths</h1>
        <p class="mt-2 text-navy-600">Structured sequences of courses to guide your professional development.</p>
    </div>
</div>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    @if($paths->count())
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($paths as $path)
                <div class="bg-white rounded-xl border border-navy-100 overflow-hidden">
                    @if($path->image)
                        <img src="{{ $path->image }}" alt="{{ $path->title }}" class="w-full h-40 object-cover" loading="lazy">
                    @endif
                    <div class="p-5">
                        <h3 class="font-semibold text-navy-900">{{ $path->title }}</h3>
                        <p class="mt-2 text-sm text-navy-600 line-clamp-2">{{ $path->description }}</p>
                        <p class="mt-3 text-xs text-navy-500">{{ $path->estimated_duration_hours }}h estimated · {{ $path->courses->count() }} {{ Str::plural('course', $path->courses->count()) }}</p>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-8">{{ $paths->links() }}</div>
    @else
        <div class="bg-white rounded-xl border border-navy-100 p-10 text-center text-navy-600">No learning paths published yet.</div>
    @endif
</div>
@endsection