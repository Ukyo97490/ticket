@extends('layouts.app')

@section('title', 'Inscription')

@section('content')

<div class="max-w-sm mx-auto py-10">

    <div class="mb-8 text-center">
        <h1 class="text-2xl font-semibold tracking-tight">Créer un compte</h1>
        <p class="mt-1.5 text-sm text-zinc-500">
            Déjà inscrit ?
            <a href="{{ route('login') }}" class="text-zinc-900 underline underline-offset-2">Se connecter</a>
        </p>
    </div>

    <form action="{{ route('register') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-sm font-medium text-zinc-700 mb-1.5">Nom complet</label>
            <input type="text" name="name" id="name"
                   value="{{ old('name') }}"
                   autocomplete="name"
                   class="w-full rounded-lg border border-zinc-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-zinc-900 focus:border-transparent @error('name') border-red-400 @enderror">
            @error('name')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-zinc-700 mb-1.5">Adresse email</label>
            <input type="email" name="email" id="email"
                   value="{{ old('email') }}"
                   autocomplete="email"
                   class="w-full rounded-lg border border-zinc-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-zinc-900 focus:border-transparent @error('email') border-red-400 @enderror">
            @error('email')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-zinc-700 mb-1.5">Mot de passe</label>
            <input type="password" name="password" id="password"
                   autocomplete="new-password"
                   class="w-full rounded-lg border border-zinc-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-zinc-900 focus:border-transparent @error('password') border-red-400 @enderror">
            @error('password')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-zinc-700 mb-1.5">Confirmer le mot de passe</label>
            <input type="password" name="password_confirmation" id="password_confirmation"
                   autocomplete="new-password"
                   class="w-full rounded-lg border border-zinc-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-zinc-900 focus:border-transparent">
        </div>

        <button type="submit"
                class="w-full rounded-lg bg-zinc-900 text-white px-4 py-2.5 text-sm font-medium hover:bg-zinc-700 transition-colors">
            Créer mon compte
        </button>
    </form>

</div>

@endsection
