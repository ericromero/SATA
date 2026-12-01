<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-white dark:bg-zinc-800">
        <flux:sidebar sticky stashable class="border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:sidebar.toggle class="lg:hidden" icon="x-mark" />

            <!-- Encabezado Laravel Starter Kit -->
            <a href="{{ route('dashboard') }}" class="me-5 flex items-center space-x-2 rtl:space-x-reverse" wire:navigate>
                <span class="font-bold text-base text-zinc-900 dark:text-white">Laravel Starter Kit</span>
            </a>

            <!-- Navegación limpia -->
            <flux:navlist variant="outline">
                <flux:navlist.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>
                    Dashboard
                </flux:navlist.item>

                <flux:navlist.item icon="chat-bubble-left-right" :href="route('buzon.index')" :current="request()->routeIs('buzon.*')">
                    <div class="flex items-center justify-between w-full">
                        <span>Buzón</span>
                        @if(($notificacionesSinLeer ?? 0) > 0)
                            <span style="background-color: #ef4444; color: #ffffff; font-size: 11px; font-weight: 700; min-width: 18px; height: 18px; padding: 0 5px; border-radius: 9999px; display: inline-flex; align-items: center; justify-content: center;">
                                {{ $notificacionesSinLeer }}
                            </span>
                        @endif
                    </div>
                </flux:navlist.item>
            </flux:navlist>

            <flux:spacer />

            <!-- Perfil de usuario y botón Salir -->
            <div class="border-t border-zinc-200 pt-3 mt-3 flex items-center justify-between gap-2 text-xs">
                <div class="flex items-center gap-2 truncate">
                    <span class="inline-flex h-7 w-7 items-center justify-center rounded bg-zinc-200 font-bold text-zinc-700 flex-shrink-0">
                        {{ auth()->user()->initials() }}
                    </span>
                    <span class="font-medium text-zinc-800 truncate">{{ auth()->user()->name }}</span>
                </div>

                <form method="POST" action="{{ route('logout') }}" class="flex-shrink-0">
                    @csrf
                    <button type="submit" class="text-red-600 hover:text-red-800 font-semibold">
                        Salir
                    </button>
                </form>
            </div>
        </flux:sidebar>

        <!-- Barra superior en móvil -->
        <flux:header class="lg:hidden">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />
            <flux:spacer />
        </flux:header>

        {{ $slot }}

        @fluxScripts
    </body>
</html>