@props([
    'href',
    'active' => false,
])

@php
$classes = $active
    ? 'group flex items-center gap-2.5 rounded-lg bg-slate-100 px-3 py-2 text-sm font-semibold text-black transition'
    : 'group flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-medium text-black hover:bg-slate-100 hover:text-black transition';
@endphp

<a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
