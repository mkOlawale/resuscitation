<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Services\CertificateService;

class CertificateController extends Controller
{
    public function __construct(private CertificateService $certificates) {}

    public function index()
    {
        $certificates = Certificate::with(['course.category'])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(12);

        return view('student.certificates.index', compact('certificates'));
    }

    public function show(Certificate $certificate)
    {
        if ($certificate->user_id !== auth()->id() && !auth()->user()->is_admin) {
            abort(403);
        }

        $certificate->load(['user', 'course.category', 'course.instructor']);
        return view('student.certificates.show', compact('certificate'));
    }

    public function download(Certificate $certificate)
    {
        if ($certificate->user_id !== auth()->id() && !auth()->user()->is_admin) {
            abort(403);
        }
        if ($certificate->is_revoked) {
            return redirect()->route('certificates.index')->with('error', 'This certificate has been revoked.');
        }
        return $this->certificates->generatePdf($certificate);
    }
}