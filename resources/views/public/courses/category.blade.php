@extends('layouts.public')

@section('title', $category->name.' — Advance Resuscitation Academy')
@section('meta_description', $category->description ?? 'Courses in '.$category->name)

@section('content')
<div class="bg-white border-b border-navy-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <a href="{{ route('courses.index') }}" class="text-sm text-navy-500 hover:text-teal-600">← All Courses</a>
        <h1 class="mt-3 text-3xl font-bold text-navy-900">{{ $category->name }}</h1>
        @if($category->description)
            <p class="mt-2 text-navy-600 max-w-2xl">{{ $category->description }}</p>
        @endif
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    @if($courses->count())
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($courses as $course)
                @include('public.courses._card', ['course' => $course])
            @endforeach
        </div>
        <div class="mt-8">{{ $courses->links() }}</div>
    @else
        <div class="bg-white rounded-xl border border-navy-100 p-10 text-center text-navy-600">
            No courses published in this category yet.
        </div>
    @endif
</div>
@endsection