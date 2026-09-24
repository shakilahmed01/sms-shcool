<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-slate-900 bg-slate-50 selection:bg-slate-900 selection:text-white">
        <div
            x-data="{ sidebarOpen: false, commandPaletteOpen: false }"
            x-init="$watch('sidebarOpen', value => { if (window.innerWidth < 1024) document.body.classList.toggle('overflow-hidden', value); })"
            class="min-h-screen bg-slate-50 overflow-x-hidden"
        >
            <div
                x-show="sidebarOpen"
                x-cloak
                x-transition:enter="transition-opacity ease-linear duration-200"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition-opacity ease-linear duration-200"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="fixed inset-0 z-40 bg-slate-900/60 backdrop-blur-xs lg:hidden"
                @click="sidebarOpen = false"
                @keydown.escape.window="sidebarOpen = false"
                aria-hidden="true"
            ></div>

            <!-- Command Palette Modal -->
            <x-smart-command-palette />

            <!-- Flash Notification Toast -->
            <x-flash />

            <div class="lg:flex lg:min-h-screen">
                @include('layouts.sidebar')

                <div class="flex min-w-0 flex-1 flex-col">
                    @include('layouts.topbar')

                    @isset($header)
                        <div class="border-b border-slate-200 bg-white">
                            <div class="px-4 py-4 sm:px-6 lg:px-8">
                                {{ $header }}
                            </div>
                        </div>
                    @endisset

                    <main class="flex-1">
                        <div class="px-4 pt-4 sm:px-6 lg:px-8">
                        </div>
                        {{ $slot }}
                    </main>
                </div>
            </div>
        </div>
    </body>
</html>
