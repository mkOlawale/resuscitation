@extends('layouts.public')

@section('title', 'Courses — Advance Resuscitation Academy')

@section('content')
<div class="bg-white border-b border-navy-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <h1 class="text-3xl font-bold text-navy-900">All Courses</h1>
        <p class="mt-2 text-navy-600">Professional medical education across resuscitation, emergency medicine, and critical care.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="grid lg:grid-cols-4 gap-8">
        {{-- Filters --}}
        <aside>
            <form method="GET" class="space-y-5">
                <div>
                    <label class="block text-sm font-semibold text-navy-900 mb-2">Search</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Course title or keyword" class="w-full rounded-lg border border-navy-200 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-navy-900 mb-2">Category</label>
                    <select name="category" class="w-full rounded-lg border border-navy-200 px-3 py-2 text-sm">
                        <option value="">All categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->slug }}" @selected(request('category') === $cat->slug)>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-navy-900 mb-2">Level</label>
                    <select name="level" class="w-full rounded-lg border border-navy-200 px-3 py-2 text-sm">
                        <option value="">All levels</option>
                        @foreach(['beginner', 'intermediate', 'advanced'] as $lvl)
                            <option value="{{ $lvl }}" @selected(request('level') === $lvl)>{{ ucfirst($lvl) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-navy-900 mb-2">Price</label>
                    <select name="price" class="w-full rounded-lg border border-navy-200 px-3 py-2 text-sm">
                        <option value="">All</option>
                        <option value="free" @selected(request('price') === 'free')>Free</option>
                        <option value="paid" @selected(request('price') === 'paid')>Paid</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-navy-900 mb-2">Instructor</label>
                    <select name="instructor" class="w-full rounded-lg border border-navy-200 px-3 py-2 text-sm">
                        <option value="">All instructors</option>
                        @foreach($instructors as $ins)
                            <option value="{{ $ins->id }}" @selected((string)request('instructor') === (string)$ins->id)>{{ $ins->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-navy-900 mb-2">Sort by</label>
                    <select name="sort" class="w-full rounded-lg border border-navy-200 px-3 py-2 text-sm">
                        <option value="newest" @selected(request('sort', 'newest') === 'newest')>Newest</option>
                        <option value="popular" @selected(request('sort') === 'popular')>Most popular</option>
                        <option value="price_low" @selected(request('sort') === 'price_low')>Price: low to high</option>
                        <option value="price_high" @selected(request('sort') === 'price_high')>Price: high to low</option>
                    </select>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="flex-1 bg-navy-800 hover:bg-navy-900 text-white text-sm font-semibold px-4 py-2 rounded-lg">Apply</button>
                    <a href="{{ route('courses.index') }}" class="px-4 py-2 rounded-lg border border-navy-200 text-sm text-navy-700 hover:bg-navy-50">Reset</a>
                </div>
            </form>
        </aside>

        {{-- Results --}}
        <div class="lg:col-span-3">
            <div class="mb-4 text-sm text-navy-600">
                Showing {{ $courses->firstItem() ?? 0 }}–{{ $courses->lastItem() ?? 0 }} of {{ $courses->total() }} {{ Str::plural('course', $courses->total()) }}
            </div>
            @if($courses->count())
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($courses as $course)
                        @include('public.courses._card', ['course' => $course])
                    @endforeach
                </div>
                <div class="mt-8">{{ $courses->links() }}</div>
            @else
                <div class="bg-white rounded-xl border border-navy-100 p-10 text-center">
                    <p class="text-navy-600">No courses match your filters.</p>
                    <a href="{{ route('courses.index') }}" class="mt-4 inline-block text-teal-600 font-semibold text-sm">Reset filters</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection