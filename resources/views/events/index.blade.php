@extends('layouts.app')

@section('title', 'Événements')

@section('content')

<div class="mb-10">
    <h1 class="text-3xl font-semibold tracking-tight">Événements à venir</h1>
    <p class="mt-2 text-zinc-500">Découvrez et réservez vos billets en quelques secondes.</p>
</div>

@if($events->isEmpty())
    <div class="rounded-xl border border-zinc-200 bg-white p-12 text-center">
        <p class="text-zinc-500">Aucun événement disponible pour le moment.</p>
    </div>
@else
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach($events as $event)
            <a href="{{ route('events.show', $event->slug) }}"
               class="group rounded-xl border border-zinc-200 bg-white overflow-hidden hover:border-zinc-400 transition-colors duration-150">

                @if($event->image_url)
                    <div class="aspect-video overflow-hidden bg-zinc-100">
                        <img src="{{ $event->image_url }}" alt="{{ $event->title }}"
                             class="h-full w-full object-cover group-hover:scale-105 transition-transform duration-300">
                    </div>
                @else
                    <div class="aspect-video bg-zinc-100 flex items-center justify-center">
                        <svg class="h-10 w-10 text-zinc-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                  d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
                        </svg>
                    </div>
                @endif

                <div class="p-5">
                    <div class="flex items-center gap-2 text-xs text-zinc-500 mb-2">
                        <span>{{ $event->date->translatedFormat('D d M Y · H\hi') }}</span>
                    </div>
                    <h2 class="font-semibold text-zinc-900 leading-snug">{{ $event->title }}</h2>
                    <p class="mt-1 text-sm text-zinc-500 truncate">{{ $event->venue }}</p>

                    <div class="mt-4 flex items-center justify-between">
                        <span class="text-sm font-medium">{{ $event->price }}</span>
                        @if($event->isSoldOut())
                            <span class="text-xs text-red-500 font-medium">Complet</span>
                        @else
                            <span class="text-xs text-zinc-400">{{ $event->available_seats }} place(s)</span>
                        @endif
                    </div>
                </div>

            </a>
        @endforeach
    </div>
@endif

@endsection
