<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseReview;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Course $course)
    {
        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'review' => ['nullable', 'string', 'max:2000'],
        ]);

        $enrolled = \App\Models\Enrollment::where('user_id', auth()->id())
            ->where('course_id', $course->id)
            ->exists();

        if (!$enrolled) {
            return back()->with('error', 'You must be enrolled to review this course.');
        }

        CourseReview::updateOrCreate(
            ['user_id' => auth()->id(), 'course_id' => $course->id],
            ['rating' => $validated['rating'], 'review' => $validated['review'] ?? null, 'is_approved' => false]
        );

        return back()->with('success', 'Thank you! Your review is pending approval.');
    }
}