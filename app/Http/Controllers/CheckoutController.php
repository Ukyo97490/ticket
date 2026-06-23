<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Order;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session;

class CheckoutController extends Controller
{
    public function create(Request $request, Event $event)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:10',
        ]);

        if ($event->isSoldOut()) {
            return back()->with('error', 'Cet événement est complet.');
        }

        $quantity = (int) $request->quantity;

        if ($quantity > $event->available_seats) {
            return back()->with('error', "Seulement {$event->available_seats} place(s) disponible(s).");
        }

        Stripe::setApiKey(config('services.stripe.secret'));

        $user = $request->user();

        $order = Order::create([
            'user_id' => $user->id,
            'event_id' => $event->id,
            'customer_name' => $user->name,
            'customer_email' => $user->email,
            'quantity' => $quantity,
            'total_cents' => $event->price_cents * $quantity,
            'status' => 'pending',
        ]);

        $session = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'eur',
                    'product_data' => [
                        'name' => $event->title,
                        'description' => $event->venue . ' · ' . $event->date->format('d/m/Y H:i'),
                    ],
                    'unit_amount' => $event->price_cents,
                ],
                'quantity' => $quantity,
            ]],
            'mode' => 'payment',
            'customer_creation' => 'always',
            'billing_address_collection' => 'required',
            'success_url' => route('checkout.success') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('checkout.cancel', $event->slug),
            'metadata' => [
                'order_id' => $order->id,
            ],
        ]);

        $order->update(['stripe_session_id' => $session->id]);

        return redirect($session->url);
    }

    public function success(Request $request)
    {
        $sessionId = $request->get('session_id');

        if (!$sessionId) {
            return redirect('/')->with('error', 'Session invalide.');
        }

        Stripe::setApiKey(config('services.stripe.secret'));

        $session = Session::retrieve([
            'id' => $sessionId,
            'expand' => ['customer', 'payment_intent'],
        ]);

        $order = Order::where('stripe_session_id', $sessionId)->firstOrFail();

        if ($session->payment_status === 'paid' && $order->status !== 'paid') {
            $order->update([
                'customer_name' => $session->customer_details->name ?? '',
                'customer_email' => $session->customer_details->email ?? '',
                'stripe_payment_intent_id' => $session->payment_intent->id ?? null,
            ]);
            $order->fulfill();
        }

        $order->load('tickets.event');

        return view('checkout.success', compact('order'));
    }

    public function cancel(string $slug)
    {
        $event = Event::where('slug', $slug)->firstOrFail();
        return view('checkout.cancel', compact('event'));
    }
}
