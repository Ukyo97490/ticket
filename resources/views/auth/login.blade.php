@extends('layouts.app')

@section('title', 'Connexion')

@section('content')

<div class="max-w-sm mx-auto py-10">

    <div class="mb-8 text-center">
        <h1 class="text-2xl font-semibold tracking-tight">Connexion</h1>
        <p class="mt-1.5 text-sm text-zinc-500">
            Pas encore de compte ?
            <a href="{{ route('register') }}" class="text-zinc-900 underline underline-offset-2">S'inscrire</a>
        </p>
    </div>

    <form action="{{ route('login') }}{{ request()->has('redirect') ? '?redirect='.urlencode(request('redirect')) : '' }}" method="POST" class="space-y-4">
        @csrf
        @if(request()->has('redirect'))
            <input type="hidden" name="redirect" value="{{ request('redirect') }}">
        @endif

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
                   autocomplete="current-password"
                   class="w-full rounded-lg border border-zinc-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-zinc-900 focus:border-transparent @error('password') border-red-400 @enderror">
            @error('password')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center gap-2">
            <input type="checkbox" name="remember" id="remember"
                   class="h-4 w-4 rounded border-zinc-300 text-zinc-900 focus:ring-zinc-900">
            <label for="remember" class="text-sm text-zinc-600">Se souvenir de moi</label>
        </div>

        <button type="submit"
                class="w-full rounded-lg bg-zinc-900 text-white px-4 py-2.5 text-sm font-medium hover:bg-zinc-700 transition-colors">
            Se connecter
        </button>
    </form>

</div>

@endsection
