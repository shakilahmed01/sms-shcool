<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $school?->name ?? config('app.name', 'School Management System') }}</title>

        <!-- Google Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

        <!-- Scripts & Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-slate-900 bg-slate-50 selection:bg-slate-900 selection:text-white">
        <div class="min-h-screen flex flex-col justify-center items-center p-4 sm:p-6">
            <div class="w-full sm:max-w-md">
                <div class="flex flex-col items-center mb-8 text-center">
                    <a href="{{ url('/') }}" class="flex flex-col items-center gap-2 group">
                        @if (! empty($school?->logo))
                            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white border border-slate-200/90 p-2 shadow-xs group-hover:border-slate-300 transition">
                                <img
                                    src="{{ $school?->logo_url ?? Storage::url($school->logo) }}"
                                    alt="{{ $school?->name ?? config('app.name') }}"
                                    class="h-10 w-10 rounded-lg object-contain"
                                >
                            </div>
                        @else
                            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-900 text-white shadow-xs group-hover:bg-slate-800 transition">
                                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342" />
                                </svg>
                            </div>
                        @endif
                        <span class="mt-2 text-xl font-bold tracking-tight text-slate-900">
                            {{ $school?->name ?? config('app.name', 'School Management System') }}
                        </span>
                        <span class="text-xs text-slate-500 font-medium">
                            {{ $currentSession?->name ? $currentSession->name . ' • ' : '' }}{{ __('Administration & Academic Portal') }}
                        </span>
                    </a>
                </div>

                <div class="w-full rounded-2xl bg-white border border-slate-200/90 p-6 sm:p-8 shadow-xs">
                    {{ $slot }}
                </div>

                <div class="mt-8 text-center text-xs text-slate-400">
                    &copy; {{ date('Y') }} {{ $school?->name ?? config('app.name') }}. {{ __('All rights reserved.') }}
                </div>
            </div>
        </div>
    </body>
</html>
