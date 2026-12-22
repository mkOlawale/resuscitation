<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Services\CertificateService;
use Illuminate\Http\Request;

class CertificateController extends Controller
{
    public function __construct(private CertificateService $certificates) {}

    public function index(Request $request)
    {
        $query = Certificate::with(['user', 'course']);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('certificate_number', 'like', "%{$s}%")
                  ->orWhere('verification_code', 'like', "%{$s}%")
                  ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%"));
            });
        }

        if ($request->filled('status')) {
            $query->where('is_revoked', $request->status === 'revoked');
        }

        $certificates = $query->latest('issued_at')->paginate(20)->withQueryString();

        return view('admin.certificates.index', compact('certificates'));
    }

    public function show(Certificate $certificate)
    {
        $certificate->load(['user', 'course']);
        return view('admin.certificates.show', compact('certificate'));
    }

    public function revoke(Request $request, Certificate $certificate)
    {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:500'],
        ]);

        $this->certificates->revoke($certificate, $validated['reason']);
        return back()->with('success', 'Certificate revoked.');
    }

    public function restore(Certificate $certificate)
    {
        $certificate->update([
            'is_revoked' => false,
            'revoked_at' => null,
            'revoke_reason' => null,
        ]);
        return back()->with('success', 'Certificate restored.');
    }
}