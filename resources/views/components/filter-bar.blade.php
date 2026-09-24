@props([
    'action' => null,
    'method' => 'GET',
])

@php
    $nonEmptyParams = array_filter(request()->except(['page', '_token']), fn($v) => filled($v));
    $activeCount = count($nonEmptyParams);
@endphp

<div {{ $attributes->merge(['class' => 'rounded-xl border border-slate-200 bg-white p-4 shadow-xs']) }}>
    <form method="{{ $method }}" @if ($action) action="{{ $action }}" @endif class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-6 items-end">
        {{ $slot }}
        <div class="flex flex-wrap items-center gap-2 sm:col-span-2 lg:col-span-4 xl:col-span-6 pt-1">
            <x-primary-button type="submit" class="sms-btn-primary">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
                <span>{{ __('Apply filters') }}</span>
            </x-primary-button>

            @if ($activeCount > 0)
                <a href="{{ $action ?? url()->current() }}" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50 hover:text-slate-900 transition shadow-2xs">
                    <svg class="h-3.5 w-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                    <span>{{ __('Clear (:count)', ['count' => $activeCount]) }}</span>
                </a>
            @endif

            @isset($actions)
                {{ $actions }}
            @endisset
        </div>
    </form>
</div>
