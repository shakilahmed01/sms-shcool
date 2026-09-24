@props([
    'status' => 'neutral',
    'label' => null,
])

@php
$tones = [
    'success' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
    'danger' => 'bg-rose-50 text-rose-700 ring-rose-600/20',
    'warning' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
    'info' => 'bg-sky-50 text-sky-700 ring-sky-600/20',
    'neutral' => 'bg-slate-50 text-slate-700 ring-slate-600/20',
];
$dots = [
    'success' => 'bg-emerald-500',
    'danger' => 'bg-rose-500',
    'warning' => 'bg-amber-500',
    'info' => 'bg-sky-500',
    'neutral' => 'bg-slate-400',
];
$class = $tones[$status] ?? $tones['neutral'];
$dot = $dots[$status] ?? $dots['neutral'];
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset {$class}"]) }}>
    <span class="h-1.5 w-1.5 rounded-full {{ $dot }}"></span>
    <span>{{ $label ?? $slot }}</span>
</span>
