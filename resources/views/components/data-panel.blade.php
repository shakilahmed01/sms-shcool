@props([
    'title' => null,
])

<div {{ $attributes->merge(['class' => 'sms-panel overflow-hidden']) }}>
    @if ($title || isset($header))
        <div class="flex items-center justify-between border-b border-slate-200 px-4 py-3 sm:px-6">
            @if ($title)
                <h2 class="text-sm font-semibold text-slate-900">{{ $title }}</h2>
            @endif
            @isset($header)
                {{ $header }}
            @endisset
        </div>
    @endif
    <div class="overflow-x-auto">
        {{ $slot }}
    </div>
    @isset($footer)
        <div class="border-t border-slate-200 px-4 py-3 sm:px-6">
            {{ $footer }}
        </div>
    @endisset
</div>
