<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Web Knjižnica') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-gray-100 text-gray-900">

    <header class="bg-white border-b">
        <div class="max-w-5xl mx-auto px-6 py-4 flex items-center justify-between">
            <div class="font-semibold text-lg">{{ config('app.name', 'Web Knjižnica - FERIT') }}</div>

            <nav class="flex items-center gap-3">
                @guest
                    <p>Za rad je potrebna prijava ili registracija</p>
                @else
                    <span class="text-sm text-gray-600">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 rounded bg-red-600 text-white hover:bg-red-700">
                            {{ __('auth.Logout') }}
                        </button>
                    </form>
                @endguest
            </nav>
        </div>
    </header>

    <main>
        <div class="w-full max-w-5xl mx-auto px-6 py-10 space-y-8">
            <div>
                <h1 class="text-2xl font-bold">Dobrodošli u web knjižnicu</h1>
            </div>

            @guest
                <div class="flex items-center gap-3">
                    <a href="{{ route('login') }}"
                       class="px-3 py-1.5 rounded bg-indigo-600 text-white hover:bg-indigo-700">
                        {{ __('auth.Login') }}
                    </a>
                    <a href="{{ route('register') }}"
                       class="px-3 py-1.5 rounded bg-slate-200 text-slate-900 hover:bg-slate-300">
                        {{ __('auth.Register') }}
                    </a>
                </div>
            @else
                <div class="grid gap-3 sm:grid-cols-2">
                    @if (auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}"
                           class="px-4 py-2 rounded bg-slate-800 text-white hover:bg-slate-900">
                            Administratorski panel
                        </a>
                    @endif

                    @if (in_array(auth()->user()->role, ['admin', 'librarian']))
                        <a href="{{ route('librarian.dashboard') }}"
                           class="px-4 py-2 rounded bg-indigo-600 text-white hover:bg-indigo-800">
                            Panel za knjižničara
                        </a>
                    @endif

                    @if (auth()->user()->role === 'member')
                        <a href="{{ route('member.dashboard') }}"
                           class="px-4 py-2 rounded bg-slate-600 text-white hover:bg-slate-700">
                            Početna stranica
                        </a>
                        <a href="{{ route('member.catalog.index') }}"
                           class="px-4 py-2 rounded bg-slate-600 text-white hover:bg-slate-700">
                            Katalog knjiga
                        </a>
                    @endif
                </div>
            @endguest
        </div>
    </main>

    <footer class="border-t mt-10">
        <div class="max-w-5xl mx-auto px-6 py-6 text-sm text-gray-500">
            FERIT - Napredno web programiranje 2025
        </div>
    </footer>

</body>
</html>
