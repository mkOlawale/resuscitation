@extends('layouts.dashboard')
@section('title', 'New Category')
@section('header', 'New Category')
@section('content')
<x-card>
    <form method="POST" action="{{ route('admin.categories.store') }}" class="space-y-4">
        @csrf
        <x-input name="name" label="Name" required />
        <x-input name="slug" label="Slug" required />
        <div>
            <label class="block text-sm font-medium text-navy-800 mb-1.5">Description</label>
            <textarea name="description" rows="3" class="w-full rounded-lg border border-navy-200 px-3 py-2.5 text-sm">{{ old('description') }}</textarea>
        </div>
        <x-input name="sort_order" type="number" label="Sort Order" :value="old('sort_order', 0)" />
        <div class="flex gap-3">
            <x-button type="submit" variant="primary">Create Category</x-button>
            <a href="{{ route('admin.categories.index') }}" class="px-4 py-2.5 rounded-lg border border-navy-200 text-sm text-navy-700 hover:bg-navy-50">Cancel</a>
        </div>
    </form>
</x-card>
@endsection