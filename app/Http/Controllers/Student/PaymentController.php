<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct(private PaymentService $payments) {}

    public function checkout(Course $course)
    {
        if ($course->is_free) {
            return redirect()->route('learn.start', $course);
        }
        return view('student.checkout', compact('course'));
    }

 public function initiate(Request $request, Course $course)
{
    if (auth()->user()->hasAccessTo($course)) {
        return redirect()->route('learn.start', $course)->with('success', 'You already have access to this course.');
    }

    $validated = $request->validate([
        'provider' => ['required', 'in:paystack,flutterwave'],
        'coupon_code' => ['nullable', 'string', 'max:50'],
    ]);

    $result = $this->payments->initiate(
        auth()->user(),
        $course,
        $validated['coupon_code'] ?? null,
        $validated['provider']
    );

    if (isset($result['error'])) {
        return back()->with('error', $result['error'])->withInput();
    }

    return redirect()->away($result['redirect']);
}

    public function callback(Request $request)
    {
        $provider = $request->query('provider', 'paystack');

        if ($provider === 'paystack') {
            $reference = $request->query('reference') ?? $request->query('trxref');
            $payment = $reference ? $this->payments->verifyPaystack($reference) : null;
        } else {
            $reference = $request->query('tx_ref');
            $transactionId = $request->query('transaction_id');
            $payment = $reference ? $this->payments->verifyFlutterwave($reference, $transactionId) : null;
        }

        if (!$payment) {
            return redirect()->route('dashboard')->with('error', 'Payment verification failed. Please contact support.');
        }

        return redirect()->route('learn.start', $payment->course)
            ->with('success', 'Payment successful! You now have access to the course.');
    }
}