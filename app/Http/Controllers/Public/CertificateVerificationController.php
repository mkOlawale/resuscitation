<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use Illuminate\Http\Request;

class CertificateVerificationController extends Controller
{
    public function show()
    {
        return view('public.verify-certificate');
    }

    public function verify(Request $request)
    {
        $request->validate([
            'query' => ['required', 'string', 'max:100'],
        ]);

        $query = trim($request->query('query'));

        $certificate = Certificate::with(['user', 'course.category'])
            ->where('certificate_number', $query)
            ->orWhere('verification_code', $query)
            ->first();

        return view('public.verify-certificate', compact('certificate', 'query'));
    }
}