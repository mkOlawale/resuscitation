<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Enrollment::with(['user', 'course']);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->whereHas('user', fn($q) => $q->where('name', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%"))
                  ->orWhereHas('course', fn($q) => $q->where('title', 'like', "%{$s}%"));
        }

        if ($request->filled('course')) {
            $query->where('course_id', $request->course);
        }

        $enrollments = $query->latest()->paginate(20)->withQueryString();
        $courses = Course::orderBy('title')->get();

        return view('admin.enrollments.index', compact('enrollments', 'courses'));
    }

    public function create()
    {
        $students = User::where('is_admin', false)->where('is_instructor', false)->orderBy('name')->get();
        $courses = Course::where('is_published', true)->orderBy('title')->get();
        return view('admin.enrollments.create', compact('students', 'courses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'course_id' => ['required', 'exists:courses,id'],
        ]);

        Enrollment::firstOrCreate(
            ['user_id' => $validated['user_id'], 'course_id' => $validated['course_id']],
            ['enrolled_at' => now()]
        );

        return redirect()->route('admin.enrollments.index')->with('success', 'Enrollment created.');
    }

    public function destroy(Enrollment $enrollment)
    {
        $enrollment->delete();
        return redirect()->route('admin.enrollments.index')->with('success', 'Enrollment removed.');
    }
}