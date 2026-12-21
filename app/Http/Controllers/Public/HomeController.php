<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use App\Models\Faq;
use App\Models\Testimonial;
use App\Models\User;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::withCount(['courses' => fn($q) => $q->where('is_published', true)])
            ->orderBy('sort_order')
            ->take(6)
            ->get();

        $featuredCourses = Course::with(['category', 'instructor'])
            ->where('is_published', true)
            ->where('is_featured', true)
            ->latest()
            ->take(6)
            ->get();

        $popularCourses = Course::with(['category', 'instructor'])
            ->where('is_published', true)
            ->withCount('enrollments')
            ->orderByDesc('enrollments_count')
            ->take(6)
            ->get();

        $newCourses = Course::with(['category', 'instructor'])
            ->where('is_published', true)
            ->latest()
            ->take(6)
            ->get();

        $testimonials = Testimonial::where('is_approved', true)->latest()->take(6)->get();
        $faqs = Faq::where('is_published', true)->orderBy('sort_order')->get();
        $instructors = User::where('is_instructor', true)->take(4)->get();

        $stats = [
            'students' => User::where('is_admin', false)->where('is_instructor', false)->count(),
            'courses' => Course::where('is_published', true)->count(),
            'enrollments' => \App\Models\Enrollment::count(),
            'categories' => Category::count(),
        ];

        return view('public.home', compact(
            'categories', 'featuredCourses', 'popularCourses', 'newCourses',
            'testimonials', 'faqs', 'instructors', 'stats'
        ));
    }
}