<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    public function __construct(private PaymentService $payments) {}

    public function paystack(Request $request)
    {
        $secret = config('services.paystack.secret_key');
        $signature = $request->header('x-paystack-signature');
        $computed = hash_hmac('sha512', $request->getContent(), $secret);

        if (!$signature || !hash_equals($computed, $signature)) {
            Log::warning('Invalid Paystack webhook signature');
            return response()->json(['error' => 'Invalid signature'], 401);
        }

        $payload = $request->all();
        $eventId = $payload['data']['id'] ?? $payload['data']['reference'] ?? null;
        if (!$eventId) {
            return response()->json(['error' => 'Missing event id'], 400);
        }

        if (!$this->payments->recordEvent('paystack', (string) $eventId, $payload['event'] ?? null, $payload)) {
            return response()->json(['status' => 'duplicate']);
        }

        if (($payload['event'] ?? '') === 'charge.success') {
            $reference = $payload['data']['reference'] ?? null;
            if ($reference) {
                $payment = Payment::where('reference', $reference)->first();
                if ($payment && $payment->status !== 'success') {
                    $this->payments->verifyPaystack($reference);
                }
            }
        }

        return response()->json(['status' => 'ok']);
    }

    public function flutterwave(Request $request)
    {
        $secretHash = config('services.flutterwave.secret_hash');
        $signature = $request->header('flutterwave-signature');

        if (!$signature || !$secretHash) {
            return response()->json(['error' => 'Invalid signature'], 401);
        }

        $computed = base64_encode(hash_hmac('sha256', $request->getContent(), $secretHash, true));
        if (!hash_equals($computed, $signature)) {
            Log::warning('Invalid Flutterwave webhook signature');
            return response()->json(['error' => 'Invalid signature'], 401);
        }

        $payload = $request->all();
        $eventId = $payload['data']['id'] ?? $payload['data']['tx_ref'] ?? null;
        if (!$eventId) {
            return response()->json(['error' => 'Missing event id'], 400);
        }

        if (!$this->payments->recordEvent('flutterwave', (string) $eventId, $payload['event'] ?? null, $payload)) {
            return response()->json(['status' => 'duplicate']);
        }

        if (($payload['event'] ?? '') === 'charge.completed' && ($payload['data']['status'] ?? '') === 'successful') {
            $reference = $payload['data']['tx_ref'] ?? null;
            $transactionId = $payload['data']['id'] ?? null;
            if ($reference) {
                $this->payments->verifyFlutterwave($reference, $transactionId ? (string) $transactionId : null);
            }
        }

        return response()->json(['status' => 'ok']);
    }
}