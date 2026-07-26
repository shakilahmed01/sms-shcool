<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $notice->title }}</h2>
            <a href="{{ route('notices.index') }}" class="text-sm text-indigo-600 hover:text-indigo-900">{{ __('Back') }}</a>
        </div>
    </x-slot>
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow sm:rounded-lg p-6 space-y-4">
                <div class="text-sm text-gray-500">
                    {{ $notice->published_at?->format('Y-m-d H:i') }} · {{ $notice->creator->name }} · {{ $notice->audience->label() }}
                </div>
                <div class="text-gray-900 whitespace-pre-wrap">{{ $notice->body }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
