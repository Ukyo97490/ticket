@extends('layouts.app')

@section('title', 'Commande confirmée')

@section('content')

<div class="max-w-2xl mx-auto">

    <div class="text-center mb-10">
        <div class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-green-100 mb-4">
            <svg class="h-7 w-7 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        <h1 class="text-2xl font-semibold tracking-tight">Paiement confirmé !</h1>
        <p class="mt-2 text-zinc-500">
            Merci {{ $order->customer_name }}, vos billets sont prêts.
        </p>
    </div>

    <div class="rounded-xl border border-zinc-200 bg-white overflow-hidden mb-6">
        <div class="px-6 py-4 border-b border-zinc-100 flex items-center justify-between">
            <span class="text-sm font-medium">Récapitulatif de commande</span>
            <span class="text-xs text-zinc-400">#{{ $order->id }}</span>
        </div>
        <div class="px-6 py-4 text-sm text-zinc-600 space-y-2">
            <div class="flex justify-between">
                <span>Événement</span>
                <span class="font-medium text-zinc-900">{{ $order->event->title }}</span>
            </div>
            <div class="flex justify-between">
                <span>Date</span>
                <span>{{ $order->event->date->translatedFormat('d F Y à H\hi') }}</span>
            </div>
            <div class="flex justify-between">
                <span>Lieu</span>
                <span>{{ $order->event->venue }}</span>
            </div>
            <div class="flex justify-between">
                <span>Quantité</span>
                <span>{{ $order->quantity }} billet{{ $order->quantity > 1 ? 's' : '' }}</span>
            </div>
            <div class="flex justify-between pt-2 border-t border-zinc-100 font-medium text-zinc-900">
                <span>Total payé</span>
                <span>{{ $order->total }}</span>
            </div>
        </div>
    </div>

    <h2 class="text-sm font-medium text-zinc-700 mb-3">
        Vos billets ({{ $order->tickets->count() }})
    </h2>

    <div class="space-y-3">
        @foreach($order->tickets as $index => $ticket)
            <div class="rounded-xl border border-zinc-200 bg-white px-6 py-4 flex items-center justify-between">
                <div>
                    <div class="text-xs text-zinc-500 mb-0.5">Billet #{{ $index + 1 }}</div>
                    <a href="{{ route('tickets.show', $ticket->code) }}"
                       class="font-mono text-sm font-semibold tracking-widest text-zinc-900 hover:text-zinc-600 transition-colors">
                        {{ $ticket->code }}
                    </a>
                </div>
                <a href="{{ route('tickets.show', $ticket->code) }}"
                   class="text-xs text-zinc-500 hover:text-zinc-900 transition-colors">
                    Voir →
                </a>
            </div>
        @endforeach
    </div>

    <p class="mt-6 text-xs text-zinc-400 text-center">
        Conservez vos codes de billet — ils seront nécessaires à l'entrée de l'événement.
    </p>

    <div class="mt-8 text-center">
        <a href="{{ route('events.index') }}"
           class="inline-flex items-center gap-1.5 text-sm text-zinc-500 hover:text-zinc-900 transition-colors">
            ← Voir d'autres événements
        </a>
    </div>

</div>

@endsection
