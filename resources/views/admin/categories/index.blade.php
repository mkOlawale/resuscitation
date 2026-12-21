@extends('layouts.dashboard')
@section('title', 'Categories')
@section('header', 'Categories')
@section('content')
<div class="flex justify-between mb-4">
    <p class="text-sm text-navy-600">{{ $categories->count() }} categories</p>
    <a href="{{ route('admin.categories.create') }}" class="bg-teal-500 hover:bg-teal-600 text-white text-sm font-semibold px-4 py-2 rounded-lg">+ New Category</a>
</div>
<x-card padding="p-0">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-navy-50 text-navy-700">
                <tr>
                    <th class="text-left px-4 py-3">Name</th>
                    <th class="text-left px-4 py-3">Slug</th>
                    <th class="text-left px-4 py-3">Courses</th>
                    <th class="text-right px-4 py-3">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-navy-100">
                @foreach($categories as $cat)
                    <tr>
                        <td class="px-4 py-3 font-medium text-navy-900">{{ $cat->name }}</td>
                        <td class="px-4 py-3 text-navy-600">{{ $cat->slug }}</td>
                        <td class="px-4 py-3 text-navy-600">{{ $cat->courses_count }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.categories.edit', $cat) }}" class="text-xs text-teal-600 hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}" class="inline ml-2" onsubmit="return confirm('Delete this category?')">
                                @csrf @method('DELETE')
                                <button class="text-xs text-red-600 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-card>
@endsection