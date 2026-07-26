@props([
    'items' => [],
])

@if (count($items))
    <nav {{ $attributes->merge(['class' => 'flex flex-wrap items-center gap-1 text-xs text-slate-500']) }} aria-label="Breadcrumb">
        <a href="{{ route('dashboard') }}" class="hover:text-slate-700">{{ __('Dashboard') }}</a>
        @foreach ($items as $item)
            <span aria-hidden="true">/</span>
            @if (! empty($item['href']) && ! $loop->last)
                <a href="{{ $item['href'] }}" class="hover:text-slate-700">{{ $item['label'] }}</a>
            @else
                <span class="text-slate-700">{{ $item['label'] }}</span>
            @endif
        @endforeach
    </nav>
@endif
