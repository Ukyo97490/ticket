@extends('layouts.app')

@section('title', 'Billet · ' . $ticket->code)

@section('content')

<div class="max-w-md mx-auto">

    <div class="rounded-2xl border border-zinc-200 bg-white overflow-hidden shadow-sm">

        {{-- En-tête --}}
        <div class="bg-zinc-900 px-6 py-8 text-white text-center">
            <div class="text-xs uppercase tracking-widest text-zinc-400 mb-1">Billet officiel</div>
            <h1 class="text-xl font-semibold">{{ $ticket->event->title }}</h1>
        </div>

        {{-- Séparation en zigzag --}}
        <div class="flex">
            <div class="h-4 w-4 rounded-full bg-zinc-50 -ml-2 border border-zinc-200 border-l-0"></div>
            <div class="flex-1 border-t border-dashed border-zinc-200 my-2"></div>
            <div class="h-4 w-4 rounded-full bg-zinc-50 -mr-2 border border-zinc-200 border-r-0"></div>
        </div>

        {{-- Infos --}}
        <div class="px-6 py-6 space-y-4 text-sm">
            <div class="flex justify-between">
                <span class="text-zinc-500">Date</span>
                <span class="font-medium">{{ $ticket->event->date->translatedFormat('d F Y') }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-zinc-500">Heure</span>
                <span class="font-medium">{{ $ticket->event->date->format('H\hi') }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-zinc-500">Lieu</span>
                <span class="font-medium text-right">{{ $ticket->event->venue }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-zinc-500">Titulaire</span>
                <span class="font-medium">{{ $ticket->order->customer_name ?: 'N/A' }}</span>
            </div>
        </div>

        {{-- Code --}}
        <div class="px-6 pb-8 text-center">
            <div class="rounded-xl bg-zinc-50 border border-zinc-100 px-4 py-5">
                <div class="text-xs text-zinc-400 uppercase tracking-widest mb-2">Code billet</div>
                <div class="font-mono text-2xl font-bold tracking-widest text-zinc-900">
                    {{ $ticket->code }}
                </div>
            </div>
            <p class="mt-3 text-xs text-zinc-400">
                Présentez ce code à l'entrée de l'événement.
            </p>
        </div>

    </div>

    <div class="mt-6 text-center">
        <a href="{{ route('events.index') }}"
           class="text-sm text-zinc-500 hover:text-zinc-900 transition-colors">
            ← Voir d'autres événements
        </a>
    </div>

</div>

@endsection
