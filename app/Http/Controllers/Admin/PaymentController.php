<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with(['user', 'course']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('provider')) {
            $query->where('provider', $request->provider);
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('reference', 'like', "%{$s}%")
                  ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%"));
            });
        }

        $payments = $query->latest()->paginate(20)->withQueryString();

        $stats = [
            'total' => Payment::where('status', 'success')->sum('amount'),
            'count' => Payment::where('status', 'success')->count(),
            'pending' => Payment::where('status', 'pending')->count(),
            'failed' => Payment::where('status', 'failed')->count(),
        ];

        return view('admin.payments.index', compact('payments', 'stats'));
    }

    public function show(Payment $payment)
    {
        $payment->load(['user', 'course']);
        return view('admin.payments.show', compact('payment'));
    }

    public function refund(Payment $payment)
    {
        if ($payment->status !== 'success') {
            return back()->with('error', 'Only successful payments can be marked as refunded.');
        }
        $payment->update(['status' => 'refunded']);
        return back()->with('success', 'Payment marked as refunded.');
    }
}