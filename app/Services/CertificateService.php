<?php

namespace App\Services;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class CertificateService
{
    public function __construct(private ProgressService $progress) {}

    public function issueIfEligible(User $user, Course $course): ?Certificate
    {
        $existing = Certificate::where('user_id', $user->id)->where('course_id', $course->id)->first();
        if ($existing) return $existing;

        $enrollment = Enrollment::where('user_id', $user->id)->where('course_id', $course->id)->first();
        if (!$enrollment || !$enrollment->completed_at) return null;

        $progress = $this->progress->courseProgress($user, $course);
        if ($progress['percentage'] < 100) return null;

        return DB::transaction(function () use ($user, $course) {
            return Certificate::create([
                'user_id' => $user->id,
                'course_id' => $course->id,
                'certificate_number' => Certificate::generateNumber(),
                'verification_code' => Certificate::generateVerificationCode(),
                'issued_at' => now(),
            ]);
        });
    }

    public function revoke(Certificate $certificate, string $reason): void
    {
        $certificate->update([
            'is_revoked' => true,
            'revoked_at' => now(),
            'revoke_reason' => $reason,
        ]);
    }

    public function generatePdf(Certificate $certificate)
    {
        $certificate->load(['user', 'course.category', 'course.instructor']);

        $pdf = Pdf::loadView('certificates.pdf', ['certificate' => $certificate])
            ->setPaper('a4', 'landscape')
            ->setOption('isRemoteEnabled', true);

        $filename = 'certificate-' . $certificate->certificate_number . '.pdf';

        return $pdf->download($filename);
    }
}