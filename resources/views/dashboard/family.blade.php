<x-app-layout>
    <x-slot name="header">
        <x-page-header
            :title="$role === 'parent' ? __('Parent Dashboard') : __('Student Dashboard')"
            :subtitle="$label"
        />
    </x-slot>

    <div class="space-y-6 px-4 pb-12 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-xs">
            <div class="flex items-center gap-2">
                <span class="text-xs font-semibold text-slate-700 uppercase tracking-wider">{{ __('Portal') }}</span>
                <span class="text-slate-300">|</span>
                <span class="text-xs text-slate-600">
                    {{ __('Welcome,') }} <strong class="text-slate-900">{{ $label ?? Auth::user()->name }}</strong>. {{ __('View academic attendance, report cards, class enrollments, and tuition fees.') }}
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
            <x-stat-card :label="__('Fees due')" :value="number_format($fees_due_total, 2)" :hint="__('Total balance due')" />
            <x-stat-card :label="__('Attendance (30 days)')" :value="$attendance_percent !== null ? $attendance_percent.'%' : '—'" :hint="$attendance_marked.' '.__('records')" />
            <x-stat-card :label="__('Active enrollments')" :value="$enrollments->count()" :hint="__('Classes enrolled')" />
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <!-- Fees Due Widget -->
            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
                <div class="mb-4 flex items-center justify-between border-b border-slate-100 pb-3">
                    <div>
                        <h3 class="font-bold text-slate-900 text-sm tracking-tight">{{ __('Fees due') }}</h3>
                        <p class="text-xs text-slate-500 mt-0.5">{{ __('Outstanding tuition & fee invoices') }}</p>
                    </div>
                </div>
                <ul class="divide-y divide-slate-100 text-sm">
                    @forelse ($fees_due as $invoice)
                        <li class="flex items-center justify-between py-3 first:pt-0 last:pb-0">
                            <div>
                                <span class="font-medium text-slate-900">{{ $invoice->invoice_no }}</span>
                                @if ($invoice->enrollment->relationLoaded('student') || $invoice->enrollment->student)
                                    <span class="text-slate-500"> &bull; {{ $invoice->enrollment->student->full_name }}</span>
                                @endif
                                <div class="text-xs text-slate-400 mt-0.5">Due: {{ $invoice->due_date?->format('M j, Y') ?? 'Immediate' }}</div>
                            </div>
                            <span class="font-semibold text-rose-600 tabular-nums">{{ number_format($invoice->due, 2) }}</span>
                        </li>
                    @empty
                        <li class="py-8 text-center text-xs text-slate-400">{{ __('No outstanding fees.') }}</li>
                    @endforelse
                </ul>
            </div>

            <!-- Published Exams & Results Widget -->
            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
                <div class="mb-4 flex items-center justify-between border-b border-slate-100 pb-3">
                    <div>
                        <h3 class="font-bold text-slate-900 text-sm tracking-tight">{{ __('Published examinations') }}</h3>
                        <p class="text-xs text-slate-500 mt-0.5">{{ __('Recent assessments and schedules') }}</p>
                    </div>
                </div>
                <ul class="divide-y divide-slate-100 text-sm">
                    @forelse ($published_exams as $exam)
                        <li class="flex items-center justify-between py-3 first:pt-0 last:pb-0">
                            <div>
                                <span class="font-medium text-slate-900">{{ $exam->name }}</span>
                                <div class="text-xs text-slate-400 mt-0.5">
                                    {{ $exam->academicSession?->name }} &bull; {{ $exam->start_date->format('M j, Y') }}
                                </div>
                            </div>
                            <span class="inline-flex items-center rounded-md bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700">
                                {{ $exam->status->label() }}
                            </span>
                        </li>
                    @empty
                        <li class="py-8 text-center text-xs text-slate-400">{{ __('No published exams.') }}</li>
                    @endforelse
                </ul>
            </div>

            <!-- Notice Board Widget -->
            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs lg:col-span-2">
                <div class="mb-4 flex items-center justify-between border-b border-slate-100 pb-3">
                    <div>
                        <h3 class="font-bold text-slate-900 text-sm tracking-tight">{{ __('Notice board') }}</h3>
                        <p class="text-xs text-slate-500 mt-0.5">{{ __('School announcements and bulletins') }}</p>
                    </div>
                    <a href="{{ route('notices.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">
                        {{ __('View all') }} &rarr;
                    </a>
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse ($notices as $notice)
                        <div class="py-3 first:pt-0 last:pb-0">
                            <a href="{{ route('notices.show', $notice) }}" class="block truncate text-sm font-medium text-slate-900 hover:underline">
                                {{ $notice->title }}
                            </a>
                            <div class="text-xs text-slate-400 mt-0.5">
                                {{ $notice->published_at?->format('M j, Y') }}
                            </div>
                        </div>
                    @empty
                        <div class="py-8 text-center text-xs text-slate-400">
                            {{ __('No announcements.') }}
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
