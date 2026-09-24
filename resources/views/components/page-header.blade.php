@props([
    'title',
    'subtitle' => null,
    'breadcrumbs' => [],
])

<div {{ $attributes->merge(['class' => 'flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between py-1']) }}>
    <div class="min-w-0">
        @if (count($breadcrumbs))
            <x-breadcrumbs :items="$breadcrumbs" class="mb-1.5" />
        @endif
        <h1 class="truncate text-2xl sm:text-3xl font-extrabold text-slate-900 font-display tracking-tight">{{ $title }}</h1>
        @if ($subtitle)
            <p class="mt-1 text-xs sm:text-sm text-slate-500">{{ $subtitle }}</p>
        @endif
    </div>
    @isset($actions)
        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            {{ $actions }}
        </div>
    @endisset
</div>
