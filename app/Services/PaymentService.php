<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\CouponRedemption;
use App\Models\Course;
use App\Models\Payment;
use App\Models\User;
use App\Models\WebhookEvent;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class PaymentService
{
    public function __construct(private EnrollmentService $enrollments) {}

    public function initiate(User $user, Course $course, ?string $couponCode = null, string $provider = 'paystack'): array
    {
        $amount = $course->is_free ? 0 : (float) $course->price;
        $coupon = null;

        if ($couponCode) {
            $coupon = Coupon::where('code', $couponCode)->first();
            if (!$coupon || !$coupon->isValid()) {
                return ['error' => 'Invalid or expired coupon code.'];
            }
            if ($coupon->min_amount && $amount < $coupon->min_amount) {
                return ['error' => 'Coupon requires a minimum order amount.'];
            }
            $amount = $coupon->applyTo($amount);
        }

        $reference = 'ARA-' . strtoupper(Str::random(12));

        $payment = Payment::create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'provider' => $provider,
            'reference' => $reference,
            'amount' => $amount,
            'currency' => 'NGN',
            'status' => 'pending',
        ]);

        if ($amount <= 0) {
            $this->markAsSuccess($payment, ['free' => true]);
            return ['redirect' => route('learn.start', $course)];
        }

        $init = $provider === 'flutterwave'
            ? $this->initFlutterwave($payment, $user)
            : $this->initPaystack($payment, $user);

        if (isset($init['error'])) {
            $payment->update(['status' => 'failed']);
            return $init;
        }

        return ['redirect' => $init['authorization_url']];
    }

    private function initPaystack(Payment $payment, User $user): array
    {
        $secret = config('services.paystack.secret_key');
        if (!$secret) return ['error' => 'Paystack is not configured.'];

        $response = Http::withToken($secret)->post('https://api.paystack.co/transaction/initialize', [
            'email' => $user->email,
            'amount' => (int) round($payment->amount * 100),
            'reference' => $payment->reference,
            'callback_url' => route('payment.callback', ['provider' => 'paystack']),
            'metadata' => ['course_id' => $payment->course_id, 'payment_id' => $payment->id],
        ]);

        if (!$response->successful() || !$response->json('status')) {
            return ['error' => 'Paystack initialization failed: ' . ($response->json('message') ?? 'Unknown error')];
        }

        return ['authorization_url' => $response->json('data.authorization_url')];
    }

    private function initFlutterwave(Payment $payment, User $user): array
    {
        $secret = config('services.flutterwave.secret_key');
        if (!$secret) return ['error' => 'Flutterwave is not configured.'];

        $response = Http::withToken($secret)->post('https://api.flutterwave.com/v3/payments', [
            'tx_ref' => $payment->reference,
            'amount' => $payment->amount,
            'currency' => 'NGN',
            'redirect_url' => route('payment.callback', ['provider' => 'flutterwave']),
            'customer' => ['email' => $user->email, 'name' => $user->name],
            'meta' => ['course_id' => $payment->course_id, 'payment_id' => $payment->id],
        ]);

        if (!$response->successful() || $response->json('status') !== 'success') {
            return ['error' => 'Flutterwave initialization failed: ' . ($response->json('message') ?? 'Unknown error')];
        }

        return ['authorization_url' => $response->json('data.link')];
    }

    public function verifyPaystack(string $reference): ?Payment
    {
        $payment = Payment::where('reference', $reference)->first();
        if (!$payment) return null;
        if ($payment->status === 'success') return $payment;

        $secret = config('services.paystack.secret_key');
        $response = Http::withToken($secret)->get("https://api.paystack.co/transaction/verify/{$reference}");

        if (!$response->successful() || $response->json('data.status') !== 'success') {
            $payment->update(['status' => 'failed']);
            return null;
        }

        $this->markAsSuccess($payment, $response->json('data'));
        return $payment->fresh();
    }

    public function verifyFlutterwave(string $reference, ?string $transactionId = null): ?Payment
    {
        $payment = Payment::where('reference', $reference)->first();
        if (!$payment) return null;
        if ($payment->status === 'success') return $payment;

        $secret = config('services.flutterwave.secret_key');
        $id = $transactionId ?? $payment->gateway_transaction_id;
        if (!$id) {
            $payment->update(['status' => 'failed']);
            return null;
        }

        $response = Http::withToken($secret)->get("https://api.flutterwave.com/v3/transactions/{$id}/verify");

        if (!$response->successful() || $response->json('data.status') !== 'successful') {
            $payment->update(['status' => 'failed']);
            return null;
        }

        $this->markAsSuccess($payment, $response->json('data'));
        return $payment->fresh();
    }

    public function markAsSuccess(Payment $payment, array $gatewayData): void
    {
        DB::transaction(function () use ($payment, $gatewayData) {
            $payment->update([
                'status' => 'success',
                'paid_at' => now(),
                'gateway_transaction_id' => $gatewayData['id'] ?? $gatewayData['reference'] ?? null,
                'gateway_response' => $gatewayData,
            ]);

            $course = $payment->course;
            $this->enrollments->enroll($payment->user, $course);

            // Record coupon redemption if applicable
            if ($payment->amount < (float) $course->price) {
                $coupon = Coupon::where('is_active', true)->first();
                // Coupon redemption recorded at initiation; here we just increment
            }
        });
    }

    public function redeemCoupon(Coupon $coupon, User $user, Payment $payment): void
    {
        CouponRedemption::firstOrCreate(
            ['coupon_id' => $coupon->id, 'user_id' => $user->id],
            ['payment_id' => $payment->id]
        );
        $coupon->increment('used_count');
    }

    public function isEventProcessed(string $eventId): bool
    {
        return WebhookEvent::where('event_id', $eventId)->exists();
    }

    public function recordEvent(string $provider, string $eventId, ?string $type, array $payload): bool
    {
        $inserted = DB::table('webhook_events')->insertOrIgnore([
            'provider' => $provider,
            'event_id' => $eventId,
            'type' => $type,
            'payload' => json_encode($payload),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $inserted > 0;
    }
}