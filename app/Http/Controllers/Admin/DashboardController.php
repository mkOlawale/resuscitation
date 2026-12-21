<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'students' => User::where('is_admin', false)->where('is_instructor', false)->count(),
            'instructors' => User::where('is_instructor', true)->count(),
            'courses' => Course::count(),
            'published' => Course::where('is_published', true)->count(),
            'enrollments' => Enrollment::count(),
            'categories' => Category::count(),
        ];

        $recentCourses = Course::with('category')->latest()->take(5)->get();
        $recentUsers = User::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentCourses', 'recentUsers'));
    }
}