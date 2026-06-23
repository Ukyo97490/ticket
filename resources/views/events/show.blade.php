@extends('layouts.app')

@section('title', $event->title)

@section('content')

<div class="mb-6">
    <a href="{{ route('events.index') }}" class="inline-flex items-center gap-1.5 text-sm text-zinc-500 hover:text-zinc-900 transition-colors">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        Tous les événements
    </a>
</div>

<div class="grid gap-10 lg:grid-cols-5">

    {{-- Infos événement --}}
    <div class="lg:col-span-3">
        @if($event->image_url)
            <div class="aspect-video rounded-xl overflow-hidden bg-zinc-100 mb-8">
                <img src="{{ $event->image_url }}" alt="{{ $event->title }}"
                     class="h-full w-full object-cover">
            </div>
        @endif

        <h1 class="text-3xl font-semibold tracking-tight">{{ $event->title }}</h1>

        <div class="mt-4 flex flex-col gap-2 text-sm text-zinc-600">
            <div class="flex items-center gap-2">
                <svg class="h-4 w-4 text-zinc-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span>{{ $event->date->translatedFormat('l d F Y à H\hi') }}</span>
            </div>
            <div class="flex items-center gap-2">
                <svg class="h-4 w-4 text-zinc-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <span>{{ $event->venue }}</span>
            </div>
        </div>

        <div class="mt-8 prose prose-zinc max-w-none text-zinc-700 leading-relaxed">
            {!! nl2br(e($event->description)) !!}
        </div>
    </div>

    {{-- Bloc achat --}}
    <div class="lg:col-span-2">
        <div class="sticky top-6 rounded-xl border border-zinc-200 bg-white p-6">
            <div class="flex items-baseline justify-between mb-6">
                <span class="text-2xl font-semibold">{{ $event->price }}</span>
                <span class="text-sm text-zinc-500">par billet</span>
            </div>

            @if($event->isSoldOut())
                <div class="rounded-lg bg-red-50 border border-red-100 px-4 py-3 text-sm text-red-600 text-center mb-4">
                    Cet événement est complet.
                </div>
            @elseif(!auth()->check())
                <a href="{{ route('login') }}?redirect={{ urlencode(url()->current()) }}"
                   class="block w-full text-center rounded-lg bg-zinc-900 text-white px-4 py-2.5 text-sm font-medium hover:bg-zinc-700 transition-colors">
                    Se connecter pour acheter
                </a>
                <p class="mt-3 text-xs text-zinc-400 text-center">
                    <a href="{{ route('register') }}" class="underline underline-offset-2">Créer un compte</a> · Paiement sécurisé via Stripe
                </p>
            @else
                <form action="{{ route('checkout.create', $event) }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label for="quantity" class="block text-sm font-medium text-zinc-700 mb-1.5">Nombre de billets</label>
                        <select name="quantity" id="quantity"
                                class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-zinc-900 focus:border-transparent">
                            @for($i = 1; $i <= min(10, $event->available_seats); $i++)
                                <option value="{{ $i }}">{{ $i }} billet{{ $i > 1 ? 's' : '' }}</option>
                            @endfor
                        </select>
                    </div>

                    <button type="submit"
                            class="w-full rounded-lg bg-zinc-900 text-white px-4 py-2.5 text-sm font-medium hover:bg-zinc-700 transition-colors duration-150">
                        Acheter maintenant
                    </button>
                </form>

                <p class="mt-4 text-xs text-zinc-400 text-center">
                    Paiement sécurisé via Stripe
                </p>
            @endif

            <div class="mt-6 pt-6 border-t border-zinc-100 text-xs text-zinc-500 space-y-1.5">
                <div class="flex justify-between">
                    <span>Places disponibles</span>
                    <span class="font-medium text-zinc-700">{{ $event->available_seats }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Capacité totale</span>
                    <span class="font-medium text-zinc-700">{{ $event->total_seats }}</span>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection
