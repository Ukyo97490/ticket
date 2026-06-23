<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Ticketly') — Billets en ligne</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-zinc-50 text-zinc-900 antialiased">

    <header class="bg-white border-b border-zinc-200">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 h-14 flex items-center justify-between">
            <a href="{{ route('events.index') }}" class="text-lg font-semibold tracking-tight">
                Ticketly
            </a>

            <nav class="flex items-center gap-1">
                @auth
                    <a href="{{ route('dashboard') }}"
                       class="rounded-lg px-3 py-1.5 text-sm text-zinc-600 hover:bg-zinc-100 transition-colors {{ request()->routeIs('dashboard') ? 'bg-zinc-100 text-zinc-900 font-medium' : '' }}">
                        Mes billets
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit"
                                class="rounded-lg px-3 py-1.5 text-sm text-zinc-600 hover:bg-zinc-100 transition-colors">
                            Déconnexion
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="rounded-lg px-3 py-1.5 text-sm text-zinc-600 hover:bg-zinc-100 transition-colors">
                        Connexion
                    </a>
                    <a href="{{ route('register') }}"
                       class="rounded-lg bg-zinc-900 text-white px-3 py-1.5 text-sm font-medium hover:bg-zinc-700 transition-colors">
                        S'inscrire
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="mx-auto max-w-5xl px-4 sm:px-6 py-10">
        @if(session('error'))
            <div class="mb-6 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif
        @if(session('success'))
            <div class="mb-6 rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif
        @yield('content')
    </main>

    <footer class="border-t border-zinc-200 mt-20">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 py-6 text-sm text-zinc-400 text-center">
            &copy; {{ date('Y') }} Ticketly · Billetterie virtuelle
        </div>
    </footer>

</body>
</html>
