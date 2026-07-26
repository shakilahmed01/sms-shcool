@props([
    'title',
    'open' => false,
])

<div x-data="{ open: {{ $open ? 'true' : 'false' }} }" class="space-y-1">
    <button
        type="button"
        @click="open = !open"
        class="flex w-full items-center justify-between rounded-md px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500 hover:bg-slate-100 hover:text-slate-700"
    >
        <span>{{ $title }}</span>
        <svg class="h-4 w-4 transition" :class="{ 'rotate-180': open }" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.17l3.71-3.94a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
        </svg>
    </button>
    <div x-show="open" class="space-y-0.5 ps-1">
        {{ $slot }}
    </div>
</div>
