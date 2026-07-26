<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $role === 'parent' ? __('Parent Dashboard') : __('Student Dashboard') }}
            @if ($label)<span class="text-base font-normal text-gray-500">· {{ $label }}</span>@endif
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <x-stat-card :label="__('Fees due')" :value="number_format($fees_due_total, 2)" />
                <x-stat-card :label="__('Attendance (30 days)')" :value="$attendance_percent !== null ? $attendance_percent.'%' : '—'" :hint="$attendance_marked.' '.__('records')" />
                <x-stat-card :label="__('Active enrollments')" :value="$enrollments->count()" />
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white shadow sm:rounded-lg p-6">
                    <h3 class="font-semibold text-gray-900 mb-4">{{ __('Fees due') }}</h3>
                    <ul class="space-y-3 text-sm">
                        @forelse ($fees_due as $invoice)
                            <li class="flex justify-between gap-4">
                                <span>
                                    {{ $invoice->invoice_no }}
                                    @if ($invoice->enrollment->relationLoaded('student') || $invoice->enrollment->student)
                                        · {{ $invoice->enrollment->student->full_name }}
                                    @endif
                                </span>
                                <span class="font-medium">{{ number_format($invoice->due, 2) }}</span>
                            </li>
                        @empty
                            <li class="text-gray-500">{{ __('No outstanding fees.') }}</li>
                        @endforelse
                    </ul>
                </div>

                <div class="bg-white shadow sm:rounded-lg p-6">
                    <h3 class="font-semibold text-gray-900 mb-4">{{ __('Published results') }}</h3>
                    <ul class="space-y-3 text-sm">
                        @forelse ($published_exams as $exam)
                            <li>
                                <span class="font-medium text-gray-900">{{ $exam->name }}</span>
                                <div class="text-gray-500">{{ $exam->academicSession->name }} · {{ $exam->published_at?->format('Y-m-d') }}</div>
                            </li>
                        @empty
                            <li class="text-gray-500">{{ __('No published results yet.') }}</li>
                        @endforelse
                    </ul>
                </div>

                <div class="bg-white shadow sm:rounded-lg p-6 lg:col-span-2">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-semibold text-gray-900">{{ __('Notices') }}</h3>
                        <a href="{{ route('notices.index') }}" class="text-sm text-indigo-600 hover:text-indigo-900">{{ __('View all') }}</a>
                    </div>
                    <ul class="space-y-3 text-sm">
                        @forelse ($notices as $notice)
                            <li>
                                <a href="{{ route('notices.show', $notice) }}" class="text-indigo-600 hover:text-indigo-900">{{ $notice->title }}</a>
                                <div class="text-gray-500">{{ $notice->published_at?->format('Y-m-d') }}</div>
                            </li>
                        @empty
                            <li class="text-gray-500">{{ __('No notices.') }}</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
