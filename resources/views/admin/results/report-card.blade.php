<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Report Card') }}</h2>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.results.report-card.pdf', [$exam, $enrollment]) }}" class="inline-flex items-center px-4 py-2 bg-gray-800 rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                    {{ __('Download PDF') }}
                </a>
                <a href="{{ route('admin.results.show', ['exam' => $exam, 'class_id' => $enrollment->class_id]) }}" class="text-sm text-indigo-600 hover:text-indigo-900">{{ __('Back') }}</a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @include('admin.results._report-card-body')
        </div>
    </div>
</x-app-layout>
