<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CourseReview;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = CourseReview::with(['user', 'course'])->latest()->paginate(20);
        return view('admin.reviews.index', compact('reviews'));
    }

    public function approve(CourseReview $review)
    {
        $review->update(['is_approved' => true]);
        return back()->with('success', 'Review approved.');
    }

    public function reject(CourseReview $review)
    {
        $review->update(['is_approved' => false]);
        return back()->with('success', 'Review unapproved.');
    }

    public function destroy(CourseReview $review)
    {
        $review->delete();
        return back()->with('success', 'Review deleted.');
    }
}