<?php

namespace App\Http\Controllers\Webhooks;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Stripe\Exception\SignatureVerificationException;
use Stripe\Webhook;

class StripeWebhookController extends Controller
{
    public function handle(Request $request): Response
    {
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $secret = config('services.stripe.webhook_secret');

        try {
            $event = Webhook::constructEvent($payload, $sigHeader, $secret);
        } catch (SignatureVerificationException $e) {
            return response('Invalid signature', 400);
        }

        match ($event->type) {
            'payment_intent.succeeded' => $this->handlePaymentSucceeded($event->data->object),
            'payment_intent.payment_failed' => $this->handlePaymentFailed($event->data->object),
            default => null,
        };

        return response('OK', 200);
    }

    private function handlePaymentSucceeded(object $paymentIntent): void
    {
        $payment = Payment::where('transaction_id', $paymentIntent->id)->first();
        if (!$payment) return;

        $payment->update(['status' => 'paid', 'paid_at' => now()]);
        $order = $payment->order;
        if ($order && $order->status === 'pending') {
            $order->update(['status' => 'confirmed', 'paid_at' => now()]);
            $order->statusHistory()->create(['status' => 'confirmed', 'note' => 'Paiement confirmé via Stripe.']);
        }
    }

    private function handlePaymentFailed(object $paymentIntent): void
    {
        $payment = Payment::where('transaction_id', $paymentIntent->id)->first();
        if (!$payment) return;

        $payment->update(['status' => 'failed']);
    }
}
