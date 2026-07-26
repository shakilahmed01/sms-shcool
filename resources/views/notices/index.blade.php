<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Notice Board') }}</h2></x-slot>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @forelse ($notices as $notice)
                <a href="{{ route('notices.show', $notice) }}" class="block bg-white shadow sm:rounded-lg p-6 hover:bg-gray-50">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">{{ $notice->title }}</h3>
                            <p class="mt-1 text-sm text-gray-500">{{ $notice->published_at?->format('Y-m-d H:i') }} · {{ $notice->creator->name }}</p>
                            <p class="mt-3 text-sm text-gray-700 line-clamp-2">{{ \Illuminate\Support\Str::limit($notice->body, 160) }}</p>
                        </div>
                        <span class="text-xs rounded-full bg-gray-100 px-2 py-1 text-gray-700">{{ $notice->audience->label() }}</span>
                    </div>
                </a>
            @empty
                <div class="bg-white shadow sm:rounded-lg p-8 text-center text-sm text-gray-500">{{ __('No notices to show.') }}</div>
            @endforelse
            <div>{{ $notices->links() }}</div>
        </div>
    </div>
</x-app-layout>
