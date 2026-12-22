<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\LessonProgress;
use App\Models\User;

class ProgressService
{
    public function markLessonComplete(User $user, Lesson $lesson): LessonProgress
    {
        return LessonProgress::updateOrCreate(
            ['user_id' => $user->id, 'lesson_id' => $lesson->id],
            ['is_completed' => true, 'completed_at' => now()]
        );
    }

    public function markLessonIncomplete(User $user, Lesson $lesson): void
    {
        LessonProgress::where('user_id', $user->id)
            ->where('lesson_id', $lesson->id)
            ->update(['is_completed' => false, 'completed_at' => null]);
    }

   public function courseProgress(User $user, Course $course): array
{
    $lessonIds = $course->modules()
        ->where('is_published', true)
        ->with(['lessons' => fn($q) => $q->where('is_published', true)])
        ->get()
        ->flatMap(fn($m) => $m->lessons->pluck('id'))
        ->unique();

    $total = $lessonIds->count();
    if ($total === 0) {
        return ['total' => 0, 'completed' => 0, 'percentage' => 0];
    }

    $completed = LessonProgress::where('user_id', $user->id)
        ->whereIn('lesson_id', $lessonIds)
        ->where('is_completed', true)
        ->count();

    $percentage = (int) round(($completed / $total) * 100);

    $enrollment = Enrollment::where('user_id', $user->id)
        ->where('course_id', $course->id)
        ->first();

    if ($enrollment && $percentage === 100 && !$enrollment->completed_at) {
        $enrollment->update(['completed_at' => now()]);

        // Issue certificate if eligible
        try {
            app(\App\Services\CertificateService::class)->issueIfEligible($user, $course);
        } catch (\Throwable $e) {
            \Log::error('Certificate auto-issue failed', ['user_id' => $user->id, 'course_id' => $course->id, 'error' => $e->getMessage()]);
        }
    } elseif ($enrollment && $percentage < 100 && $enrollment->completed_at) {
        $enrollment->update(['completed_at' => null]);
    }

    return ['total' => $total, 'completed' => $completed, 'percentage' => $percentage];
}

    public function lastAccessedLesson(User $user, Course $course): ?Lesson
    {
        $lessonIds = $course->modules()->with(['lessons' => fn($q) => $q->where('is_published', true)])->get()
            ->flatMap(fn($m) => $m->lessons->pluck('id'));

        $lastProgress = LessonProgress::where('user_id', $user->id)
            ->whereIn('lesson_id', $lessonIds)
            ->orderByDesc('updated_at')
            ->first();

        return $lastProgress ? Lesson::find($lastProgress->lesson_id) : null;
    }
}