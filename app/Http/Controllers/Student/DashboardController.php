<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Services\ProgressService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(ProgressService $progress)
    {
        $user = auth()->user();

        $enrollments = Enrollment::with(['course.category', 'course.instructor'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $inProgress = $enrollments->filter(fn($e) => !$e->completed_at);
        $completed = $enrollments->filter(fn($e) => (bool) $e->completed_at);

        $progressData = [];
        foreach ($enrollments as $enrollment) {
            $progressData[$enrollment->course_id] = $progress->courseProgress($user, $enrollment->course);
        }

        $stats = [
            'enrolled' => $enrollments->count(),
            'in_progress' => $inProgress->count(),
            'completed' => $completed->count(),
        ];

        return view('student.dashboard', compact('enrollments', 'inProgress', 'completed', 'progressData', 'stats'));
    }
}