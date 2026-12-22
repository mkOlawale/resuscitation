<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::where('instructor_id', auth()->id())
            ->with('category')
            ->withCount('enrollments')
            ->latest()
            ->paginate(15);

        return view('instructor.courses.index', compact('courses'));
    }

    public function students(Course $course)
    {
        if ($course->instructor_id !== auth()->id()) abort(403);

        $enrollments = Enrollment::with('user')
            ->where('course_id', $course->id)
            ->latest()
            ->paginate(20);

        return view('instructor.courses.students', compact('course', 'enrollments'));
    }
}