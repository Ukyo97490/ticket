@extends('layouts.app')

@section('title', 'Paiement annulé')

@section('content')

<div class="max-w-md mx-auto text-center py-16">

    <div class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-zinc-100 mb-4">
        <svg class="h-7 w-7 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
    </div>

    <h1 class="text-2xl font-semibold tracking-tight">Paiement annulé</h1>
    <p class="mt-2 text-zinc-500">
        Votre paiement a été annulé. Aucun montant n'a été débité.
    </p>

    <div class="mt-8 flex flex-col sm:flex-row gap-3 justify-center">
        <a href="{{ route('events.show', $event->slug) }}"
           class="rounded-lg bg-zinc-900 text-white px-5 py-2.5 text-sm font-medium hover:bg-zinc-700 transition-colors">
            Réessayer
        </a>
        <a href="{{ route('events.index') }}"
           class="rounded-lg border border-zinc-200 bg-white text-zinc-700 px-5 py-2.5 text-sm font-medium hover:border-zinc-400 transition-colors">
            Voir les événements
        </a>
    </div>

</div>

@endsection
