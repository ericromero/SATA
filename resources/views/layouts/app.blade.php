<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="font-sans antialiased bg-gray-50 text-gray-900">
        <div class="min-h-screen flex flex-col">
            <!-- Barra superior minimalista -->
            <header class="h-14 bg-white border-b border-gray-200 px-6 flex items-center justify-between shrink-0">
                <div class="flex items-center gap-6">
                    <div class="flex items-center gap-2">
                        <span class="p-1.5 bg-black text-white rounded text-xs font-bold">LB</span>
                        <span class="font-semibold text-gray-800 text-sm tracking-tight">Laravel Starter Kit</span>
                    </div>

                    <nav class="flex items-center gap-4">
                        <a href="{{ route('dashboard') }}" class="px-3 py-1.5 rounded-lg text-sm font-medium {{ request()->routeIs('dashboard') ? 'bg-gray-100 text-gray-900' : 'text-gray-600 hover:bg-gray-50' }}">
                            Dashboard
                        </a>

                        <a href="{{ route('buzon.index') }}" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg text-sm font-medium {{ request()->routeIs('buzon.*') ? 'bg-gray-100 text-gray-900 font-bold' : 'text-gray-600 hover:bg-gray-50' }}">
                            <span>Buzón</span>
                            @if(($notificacionesSinLeer ?? 0) > 0)
                                <span style="background-color: #ef4444; color: #ffffff; font-size: 11px; font-weight: 700; min-width: 18px; height: 18px; padding: 0 5px; border-radius: 9999px; display: inline-flex; align-items: center; justify-content: center;">
                                    {{ $notificacionesSinLeer }}
                                </span>
                            @endif
                        </a>
                    </nav>
                </div>

                @auth
                    <div class="flex items-center gap-4 text-xs">
                        <span class="font-medium text-gray-700">{{ auth()->user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-red-600 hover:text-red-800 font-semibold">
                                Salir
                            </button>
                        </form>
                    </div>
                @endauth
            </header>

            <!-- Contenido principal a ancho completo -->
            <main class="flex-1 w-full">
                {{ $slot }}
            </main>
        </div>

        @livewireScripts
    </body>
</html>
