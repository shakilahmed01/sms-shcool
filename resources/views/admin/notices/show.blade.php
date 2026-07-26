<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $notice->title }}</h2>
            <div class="flex items-center gap-3">
                @if ($notice->isPublished())
                    <form method="POST" action="{{ route('admin.notices.unpublish', $notice) }}">@csrf<button class="text-sm text-gray-600 hover:text-gray-900">{{ __('Unpublish') }}</button></form>
                @else
                    <form method="POST" action="{{ route('admin.notices.publish', $notice) }}">@csrf<x-primary-button>{{ __('Publish') }}</x-primary-button></form>
                @endif
                <a href="{{ route('admin.notices.edit', $notice) }}" class="text-sm text-indigo-600 hover:text-indigo-900">{{ __('Edit') }}</a>
            </div>
        </div>
    </x-slot>
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <x-flash />
            <div class="bg-white shadow sm:rounded-lg p-6 space-y-4">
                <div class="text-sm text-gray-500">
                    {{ $notice->audience->label() }}
                    · {{ $notice->published_at?->format('Y-m-d H:i') ?? __('Draft') }}
                    · {{ __('By') }} {{ $notice->creator->name }}
                </div>
                <div class="prose max-w-none text-gray-900 whitespace-pre-wrap">{{ $notice->body }}</div>
                @if ($notice->recipients->isNotEmpty())
                    <div class="text-sm text-gray-600">
                        {{ __('Targets') }}:
                        @foreach ($notice->recipients as $recipient)
                            <span class="inline-flex rounded bg-gray-100 px-2 py-0.5 mr-1">
                                {{ $recipient->role ? ucfirst($recipient->role) : $recipient->schoolClass?->name }}
                            </span>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
