<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-slate-800">
        <div
            x-data="{ sidebarOpen: false }"
            class="min-h-screen bg-slate-100"
        >
            <div
                x-show="sidebarOpen"
                x-transition.opacity
                class="fixed inset-0 z-30 bg-slate-900/40 lg:hidden"
                @click="sidebarOpen = false"
            ></div>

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
