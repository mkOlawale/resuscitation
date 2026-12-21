<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;

class EnrollmentService
{
    public function enroll(User $user, Course $course, ?int $accessDays = null): Enrollment
    {
        $expiresAt = null;
        $days = $accessDays ?? $course->access_duration_days;
        if ($days) {
            $expiresAt = now()->addDays($days);
        }

        return Enrollment::firstOrCreate(
            ['user_id' => $user->id, 'course_id' => $course->id],
            ['enrolled_at' => now(), 'expires_at' => $expiresAt]
        );
    }

    public function hasAccess(User $user, Course $course): bool
    {
        if ($user->is_admin) return true;

        $enrollment = Enrollment::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->first();

        if (!$enrollment) return false;
        if ($enrollment->expires_at && $enrollment->expires_at->isPast()) return false;

        return true;
    }
}