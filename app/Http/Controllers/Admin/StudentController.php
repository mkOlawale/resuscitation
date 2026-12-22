<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('is_admin', false)->where('is_instructor', false)->withCount('enrollments');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn($q) => $q->where('name', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%"));
        }

        $students = $query->latest()->paginate(20)->withQueryString();

        return view('admin.students.index', compact('students'));
    }

    public function show(User $student)
    {
        abort_if($student->is_admin || $student->is_instructor, 404);

        $student->loadCount('enrollments');
        $enrollments = Enrollment::with('course')->where('user_id', $student->id)->latest()->get();

        return view('admin.students.show', compact('student', 'enrollments'));
    }

    public function toggleActive(User $student)
    {
        // No active flag — skipping for now
        return back();
    }
}