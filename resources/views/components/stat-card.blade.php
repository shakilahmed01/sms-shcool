@props(['label', 'value', 'hint' => null, 'href' => null])
<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
    <div class="text-sm text-gray-500">{{ $label }}</div>
    <div class="mt-2 text-2xl font-semibold text-gray-900">
        @if ($href)
            <a href="{{ $href }}" class="hover:text-indigo-700">{{ $value }}</a>
        @else
            {{ $value }}
        @endif
    </div>
    @if ($hint)
        <div class="mt-1 text-xs text-gray-500">{{ $hint }}</div>
    @endif
</div>
