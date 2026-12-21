<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CourseRequest;
use App\Models\Category;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $query = Course::with(['category', 'instructor'])->withCount('enrollments');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where('title', 'like', "%{$s}%");
        }
        if ($request->filled('status')) {
            match ($request->status) {
                'published' => $query->where('is_published', true),
                'draft' => $query->where('is_published', false),
                'featured' => $query->where('is_featured', true),
                default => null,
            };
        }
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $courses = $query->latest()->paginate(15)->withQueryString();
        $categories = Category::orderBy('sort_order')->get();

        return view('admin.courses.index', compact('courses', 'categories'));
    }

    public function create()
    {
        $categories = Category::orderBy('sort_order')->get();
        $instructors = User::where('is_instructor', true)->get();

        return view('admin.courses.create', compact('categories', 'instructors'));
    }

    public function store(CourseRequest $request)
    {
        $data = $request->validated();
        $data = $this->handleFiles($request, $data);
        $data = $this->transformLists($data);

        Course::create($data);

        return redirect()->route('admin.courses.index')->with('success', 'Course created successfully.');
    }

    public function edit(Course $course)
    {
        $categories = Category::orderBy('sort_order')->get();
        $instructors = User::where('is_instructor', true)->get();

        return view('admin.courses.edit', compact('course', 'categories', 'instructors'));
    }

    public function update(CourseRequest $request, Course $course)
    {
        $data = $request->validated();
        $data = $this->handleFiles($request, $data, $course);
        $data = $this->transformLists($data);

        $course->update($data);

        return redirect()->route('admin.courses.index')->with('success', 'Course updated successfully.');
    }

    public function destroy(Course $course)
    {
        $course->delete();
        return redirect()->route('admin.courses.index')->with('success', 'Course deleted.');
    }

    public function togglePublish(Course $course)
    {
        $course->update(['is_published' => !$course->is_published]);
        return back()->with('success', $course->is_published ? 'Course published.' : 'Course unpublished.');
    }

    public function toggleFeatured(Course $course)
    {
        $course->update(['is_featured' => !$course->is_featured]);
        return back()->with('success', 'Updated.');
    }

    public function preview(Course $course)
    {
        $course->load(['category', 'instructor', 'modules.lessons']);
        return view('admin.courses.preview', compact('course'));
    }

    private function handleFiles(CourseRequest $request, array $data, ?Course $existing = null): array
    {
        foreach (['thumbnail', 'banner'] as $field) {
            if ($request->hasFile($field)) {
                if ($existing && $existing->$field) {
                    Storage::disk('public')->delete($existing->$field);
                }
                $data[$field] = $request->file($field)->store('courses', 'public');
            } else {
                unset($data[$field]);
            }
        }
        return $data;
    }

    private function transformLists(array $data): array
    {
        foreach (['learning_objectives', 'requirements', 'target_audience', 'what_you_learn'] as $field) {
            if (isset($data[$field]) && is_string($data[$field])) {
                $data[$field] = array_values(array_filter(array_map('trim', explode("\n", $data[$field]))));
            }
        }
        return $data;
    }
}