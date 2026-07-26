@props([
    'title',
    'description' => null,
])

<section {{ $attributes->merge(['class' => 'space-y-4']) }}>
    <div class="border-b border-slate-200 pb-2">
        <h3 class="text-sm font-semibold text-slate-900">{{ $title }}</h3>
        @if ($description)
            <p class="mt-1 text-xs text-slate-500">{{ $description }}</p>
        @endif
    </div>
    <div class="space-y-4">
        {{ $slot }}
    </div>
</section>
