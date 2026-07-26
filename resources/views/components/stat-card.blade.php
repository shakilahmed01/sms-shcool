@props(['label', 'value', 'hint' => null, 'href' => null])
<div class="sms-panel p-5">
    <div class="text-sm text-slate-500">{{ $label }}</div>
    <div class="mt-2 text-2xl font-semibold text-slate-900">
        @if ($href)
            <a href="{{ $href }}" class="hover:text-teal-800">{{ $value }}</a>
        @else
            {{ $value }}
        @endif
    </div>
    @if ($hint)
        <div class="mt-1 text-xs text-slate-500">{{ $hint }}</div>
    @endif
</div>
