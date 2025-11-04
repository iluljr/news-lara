<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>@yield('title', config('app.name', 'Support FAQ Hub'))</title>
        <meta name="description" content="@yield('meta_description', 'Kumpulan knowledge base IT Support, panduan troubleshooting, dan tips produktivitas harian.')">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            @include('layouts.partials.tailwind-fallback')
        @endif

        @stack('head')
    </head>
    <body class="bg-slate-950 text-slate-100 antialiased">
        <div class="min-h-screen flex flex-col">
            <header class="border-b border-slate-800 bg-slate-900/80 backdrop-blur">
                @php($currentCategory = request()->query('category'))
                <div class="mx-auto flex max-w-6xl items-center justify-between gap-6 px-4 py-5">
                    <a href="{{ route('home') }}" class="flex items-center gap-2 text-lg font-semibold uppercase tracking-tight text-amber-400">
                        <span>{{ config('app.name', 'Support FAQ Hub') }}</span>
                    </a>

                    <nav class="flex items-center gap-6 text-sm text-slate-300">
                        <a href="{{ route('home') }}" class="transition hover:text-white {{ $currentCategory ? '' : 'text-white font-semibold' }}">Beranda</a>
                        <a href="{{ route('home', ['category' => 'Jaringan']) }}" class="transition hover:text-white {{ $currentCategory === 'Jaringan' ? 'text-white font-semibold' : '' }}">Jaringan</a>
                        <a href="{{ route('home', ['category' => 'Aplikasi']) }}" class="transition hover:text-white {{ $currentCategory === 'Aplikasi' ? 'text-white font-semibold' : '' }}">Aplikasi</a>
                        <a href="{{ route('home', ['category' => 'Perangkat']) }}" class="transition hover:text-white {{ $currentCategory === 'Perangkat' ? 'text-white font-semibold' : '' }}">Perangkat</a>
                        <a href="{{ url('/admin') }}" class="inline-flex items-center gap-1 rounded-full border border-amber-400/30 bg-amber-400/10 px-3 py-1 text-amber-300 transition hover:border-amber-300 hover:text-amber-100">
                            Admin
                        </a>
                    </nav>
                </div>
            </header>

            <main class="flex-1">
                @yield('content')
            </main>

            <footer class="border-t border-slate-800 bg-slate-900/80">
                <div class="mx-auto max-w-6xl px-4 py-8 text-sm text-slate-400">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <p>&copy; {{ date('Y') }} {{ config('app.name', 'Support FAQ Hub') }}. Semua hak dilindungi.</p>
                        <p>
                            Dibangun dengan Laravel + Filament - <a href="{{ url('/admin') }}" class="text-amber-300 transition hover:text-amber-100">Login admin</a>
                        </p>
                    </div>
                </div>
            </footer>
        </div>

        @stack('scripts')
    </body>
</html>

