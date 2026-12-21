<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $query = Course::with(['category', 'instructor'])
            ->where('is_published', true)
            ->withCount('enrollments');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('title', 'like', "%{$s}%")
                  ->orWhere('short_description', 'like', "%{$s}%")
                  ->orWhere('description', 'like', "%{$s}%");
            });
        }

        if ($request->filled('category')) {
            $query->whereHas('category', fn($q) => $q->where('slug', $request->category));
        }

        if ($request->filled('level')) {
            $query->where('level', $request->level);
        }

        if ($request->filled('instructor')) {
            $query->where('instructor_id', $request->instructor);
        }

        if ($request->filled('price')) {
            match ($request->price) {
                'free' => $query->where('is_free', true),
                'paid' => $query->where('is_free', false),
                default => null,
            };
        }

        match ($request->get('sort', 'newest')) {
            'popular' => $query->orderByDesc('enrollments_count'),
            'price_low' => $query->orderBy('price'),
            'price_high' => $query->orderByDesc('price'),
            default => $query->latest(),
        };

        $courses = $query->paginate(12)->withQueryString();
        $categories = Category::orderBy('sort_order')->get();
        $instructors = User::where('is_instructor', true)->get();

        return view('public.courses.index', compact('courses', 'categories', 'instructors'));
    }

    public function show(string $slug)
    {
        $course = Course::with(['category', 'instructor', 'modules.lessons', 'approvedReviews.user'])
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $averageRating = $course->averageRating();
        $isEnrolled = auth()->check() && $course->enrollments()->where('user_id', auth()->id())->exists();

        $related = Course::with('category')
            ->where('is_published', true)
            ->where('category_id', $course->category_id)
            ->where('id', '!=', $course->id)
            ->take(4)
            ->get();

        return view('public.courses.show', compact('course', 'averageRating', 'isEnrolled', 'related'));
    }

    public function byCategory(string $slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $courses = Course::with(['category', 'instructor'])
            ->where('category_id', $category->id)
            ->where('is_published', true)
            ->withCount('enrollments')
            ->latest()
            ->paginate(12);

        return view('public.courses.category', compact('category', 'courses'));
    }
}