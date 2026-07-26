@props([
    'action' => null,
    'method' => 'GET',
])

<div {{ $attributes->merge(['class' => 'sms-panel p-4']) }}>
    <form method="{{ $method }}" @if ($action) action="{{ $action }}" @endif class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-6 items-end">
        {{ $slot }}
        <div class="flex flex-wrap gap-2 sm:col-span-2 lg:col-span-4 xl:col-span-6">
            <x-primary-button type="submit">{{ __('Apply filters') }}</x-primary-button>
            @isset($actions)
                {{ $actions }}
            @endisset
        </div>
    </form>
</div>
