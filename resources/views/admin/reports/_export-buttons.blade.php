@php
    $query = request()->except('export');
@endphp
@if ($ready ?? false)
    <div class="flex flex-wrap gap-2">
        <a href="{{ request()->url().'?'.http_build_query(array_merge($query, ['export' => 'pdf'])) }}"
           class="inline-flex items-center px-3 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50">
            {{ __('Export PDF') }}
        </a>
        <a href="{{ request()->url().'?'.http_build_query(array_merge($query, ['export' => 'xlsx'])) }}"
           class="inline-flex items-center px-3 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50">
            {{ __('Export Excel') }}
        </a>
    </div>
@endif
