<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $courses = Course::where('instructor_id', $user->id)->withCount('enrollments')->get();
        $courseIds = $courses->pluck('id');

        $stats = [
            'courses' => $courses->count(),
            'published' => $courses->where('is_published', true)->count(),
            'students' => Enrollment::whereIn('course_id', $courseIds)->distinct('user_id')->count('user_id'),
            'enrollments' => Enrollment::whereIn('course_id', $courseIds)->count(),
        ];

        $recentEnrollments = Enrollment::with(['user', 'course'])
            ->whereIn('course_id', $courseIds)
            ->latest()
            ->take(10)
            ->get();

        return view('instructor.dashboard', compact('stats', 'courses', 'recentEnrollments'));
    }
}