@extends('layouts.app')

@section('title', 'Mes billets')

@section('content')

<div class="mb-10 flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-semibold tracking-tight">Mes billets</h1>
        <p class="mt-1 text-sm text-zinc-500">Bonjour {{ auth()->user()->name }}</p>
    </div>
    <a href="{{ route('events.index') }}"
       class="rounded-lg border border-zinc-200 bg-white px-4 py-2 text-sm font-medium text-zinc-700 hover:border-zinc-400 transition-colors">
        Voir les événements
    </a>
</div>

@if($orders->isEmpty())
    <div class="rounded-xl border border-zinc-200 bg-white p-12 text-center">
        <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-zinc-100 mb-4">
            <svg class="h-6 w-6 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                      d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
            </svg>
        </div>
        <p class="font-medium text-zinc-700">Aucun billet pour le moment</p>
        <p class="mt-1 text-sm text-zinc-500">Parcourez nos événements et achetez vos premiers billets.</p>
        <a href="{{ route('events.index') }}"
           class="mt-4 inline-flex rounded-lg bg-zinc-900 text-white px-5 py-2 text-sm font-medium hover:bg-zinc-700 transition-colors">
            Découvrir les événements
        </a>
    </div>
@else
    <div class="space-y-4">
        @foreach($orders as $order)
            <div class="rounded-xl border border-zinc-200 bg-white overflow-hidden">

                {{-- En-tête commande --}}
                <div class="px-5 py-4 flex items-center justify-between border-b border-zinc-100">
                    <div>
                        <div class="font-medium text-zinc-900">{{ $order->event->title }}</div>
                        <div class="mt-0.5 text-xs text-zinc-500 flex items-center gap-3">
                            <span>{{ $order->event->date->translatedFormat('d F Y à H\hi') }}</span>
                            <span>·</span>
                            <span>{{ $order->event->venue }}</span>
                        </div>
                    </div>
                    <div class="text-right shrink-0 ml-4">
                        <div class="text-sm font-medium">{{ $order->total }}</div>
                        <div class="text-xs text-zinc-400">{{ $order->quantity }} billet{{ $order->quantity > 1 ? 's' : '' }}</div>
                    </div>
                </div>

                {{-- Liste des billets --}}
                <div class="px-5 py-3 flex flex-wrap gap-2">
                    @foreach($order->tickets as $ticket)
                        <a href="{{ route('tickets.show', $ticket->code) }}"
                           class="inline-flex items-center gap-2 rounded-lg bg-zinc-50 border border-zinc-200 px-3 py-1.5 hover:border-zinc-400 transition-colors">
                            <svg class="h-3.5 w-3.5 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
                            </svg>
                            <span class="font-mono text-xs font-semibold tracking-widest text-zinc-700">{{ $ticket->code }}</span>
                        </a>
                    @endforeach
                </div>

            </div>
        @endforeach
    </div>

    <div class="mt-6">
        {{ $orders->links() }}
    </div>
@endif

@endsection
