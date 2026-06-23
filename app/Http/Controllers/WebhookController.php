<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Webhook;
use Stripe\Exception\SignatureVerificationException;

class WebhookController extends Controller
{
    public function handle(Request $request)
    {
        Stripe::setApiKey(config('services.stripe.secret'));

        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $secret = config('services.stripe.webhook_secret');

        try {
            $event = Webhook::constructEvent($payload, $sigHeader, $secret);
        } catch (SignatureVerificationException $e) {
            return response('Signature invalide', 400);
        }

        if ($event->type === 'checkout.session.completed') {
            $session = $event->data->object;

            $order = Order::where('stripe_session_id', $session->id)->first();

            if ($order && $session->payment_status === 'paid') {
                $order->update([
                    'customer_name' => $session->customer_details->name ?? '',
                    'customer_email' => $session->customer_details->email ?? '',
                    'stripe_payment_intent_id' => $session->payment_intent ?? null,
                ]);
                $order->fulfill();
            }
        }

        return response('OK', 200);
    }
}
