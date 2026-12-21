@extends('layouts.dashboard')
@section('title', 'Edit Category')
@section('header', 'Edit Category')
@section('content')
<x-card>
    <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="space-y-4">
        @csrf @method('PUT')
        <x-input name="name" label="Name" :value="$category->name" required />
        <x-input name="slug" label="Slug" :value="$category->slug" required />
        <div>
            <label class="block text-sm font-medium text-navy-800 mb-1.5">Description</label>
            <textarea name="description" rows="3" class="w-full rounded-lg border border-navy-200 px-3 py-2.5 text-sm">{{ old('description', $category->description) }}</textarea>
        </div>
        <x-input name="sort_order" type="number" label="Sort Order" :value="$category->sort_order" />
        <div class="flex gap-3">
            <x-button type="submit" variant="primary">Save Changes</x-button>
            <a href="{{ route('admin.categories.index') }}" class="px-4 py-2.5 rounded-lg border border-navy-200 text-sm text-navy-700 hover:bg-navy-50">Cancel</a>
        </div>
    </form>
</x-card>
@endsection