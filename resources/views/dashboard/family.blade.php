<x-app-layout>
    <x-slot name="header">
        <x-page-header
            :title="$role === 'parent' ? __('Parent Dashboard') : __('Student Dashboard')"
            :subtitle="$label"
        />
    </x-slot>

    <div class="space-y-6 px-4 pb-8 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <x-stat-card :label="__('Fees due')" :value="number_format($fees_due_total, 2)" />
            <x-stat-card :label="__('Attendance (30 days)')" :value="$attendance_percent !== null ? $attendance_percent.'%' : '—'" :hint="$attendance_marked.' '.__('records')" />
            <x-stat-card :label="__('Active enrollments')" :value="$enrollments->count()" />
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <div class="sms-panel p-6">
                <h3 class="mb-4 font-semibold text-slate-900">{{ __('Fees due') }}</h3>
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
                        <li class="text-slate-500">{{ __('No outstanding fees.') }}</li>
                    @endforelse
                </ul>
            </div>

            <div class="sms-panel p-6">
                <h3 class="mb-4 font-semibold text-slate-900">{{ __('Published results') }}</h3>
                <ul class="space-y-3 text-sm">
                    @forelse ($published_exams as $exam)
                        <li>
                            <span class="font-medium text-slate-900">{{ $exam->name }}</span>
                            <div class="text-slate-500">{{ $exam->academicSession->name }} · {{ $exam->published_at?->format('Y-m-d') }}</div>
                        </li>
                    @empty
                        <li class="text-slate-500">{{ __('No published results yet.') }}</li>
                    @endforelse
                </ul>
            </div>

            <div class="sms-panel p-6 lg:col-span-2">
                <div class="mb-4 flex items-center justify-between">
                    <h3 class="font-semibold text-slate-900">{{ __('Notices') }}</h3>
                    <a href="{{ route('notices.index') }}" class="text-sm sms-link">{{ __('View all') }}</a>
                </div>
                <ul class="space-y-3 text-sm">
                    @forelse ($notices as $notice)
                        <li>
                            <a href="{{ route('notices.show', $notice) }}" class="sms-link">{{ $notice->title }}</a>
                            <div class="text-slate-500">{{ $notice->published_at?->format('Y-m-d') }}</div>
                        </li>
                    @empty
                        <li class="text-slate-500">{{ __('No notices.') }}</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>
