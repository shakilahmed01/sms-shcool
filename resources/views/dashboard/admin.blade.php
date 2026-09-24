<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <x-page-header :title="__('Admin Dashboard')" />
                <p class="text-xs text-slate-500 mt-1">{{ now()->format('l, F j, Y') }} &bull; {{ __('Academic and administrative overview') }}</p>
            </div>
            <div class="flex items-center gap-2">
                <button
                    type="button"
                    @click="commandPaletteOpen = true"
                    class="sms-btn-secondary"
                >
                    <svg class="h-4 w-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                    <span>{{ __('Search') }}</span>
                    <kbd class="rounded border border-slate-200 bg-slate-50 px-1.5 py-0.5 text-[10px] font-semibold text-slate-400">Ctrl+K</kbd>
                </button>
                <a href="{{ route('admin.admissions.create') }}" class="sms-btn-primary">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    <span>{{ __('New Admission') }}</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6 px-4 pb-12 sm:px-6 lg:px-8">
        <!-- Quick Action Bar -->
        <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-xs">
            <div class="flex items-center gap-2">
                <span class="text-xs font-semibold text-slate-700 uppercase tracking-wider">{{ __('Quick Actions') }}</span>
                <span class="text-slate-300">|</span>
                <span class="text-xs text-slate-500">
                    {{ __('You have') }} <strong class="text-slate-800">{{ $pending_admissions }} {{ __('pending admissions') }}</strong> {{ __('and') }} <strong class="text-slate-800">{{ $open_invoices }} {{ __('open fee invoices') }}</strong>.
                </span>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.attendance.create') }}" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-100 hover:text-slate-900 transition">
                    <svg class="h-3.5 w-3.5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    <span>{{ __('Mark Attendance') }}</span>
                </a>
                <a href="{{ route('admin.payments.create') }}" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-100 hover:text-slate-900 transition">
                    <svg class="h-3.5 w-3.5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    <span>{{ __('Collect Fee') }}</span>
                </a>
                <a href="{{ route('admin.notices.create') }}" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-100 hover:text-slate-900 transition">
                    <svg class="h-3.5 w-3.5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                    </svg>
                    <span>{{ __('Post Notice') }}</span>
                </a>
            </div>
        </div>

        <!-- 4 KPI Cards -->
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <x-stat-card
                :label="__('Pending admissions')"
                :value="$pending_admissions"
                :hint="__('Review required')"
                :href="route('admin.admissions.index', ['status' => 'pending'])"
            />
            <x-stat-card
                :label="__('Fees collected today')"
                :value="number_format($fees_collected_today, 2)"
                :hint="__('Today\'s collections')"
                :href="route('admin.payments.index')"
            />
            <x-stat-card
                :label="__('Attendance today')"
                :value="$attendance_percent !== null ? $attendance_percent.'%' : '—'"
                :hint="$attendance_marked.' '.__('records marked')"
                :href="route('admin.attendance.index')"
            />
            <x-stat-card
                :label="__('Open invoices')"
                :value="$open_invoices"
                :hint="__('Unpaid & partial')"
                :href="route('admin.invoices.index')"
            />
        </div>

        <!-- Two Column Content Panels -->
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <!-- Upcoming Exams Widget -->
            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
                <div class="mb-4 flex items-center justify-between border-b border-slate-100 pb-3">
                    <div>
                        <h3 class="font-bold text-slate-900 text-sm tracking-tight">{{ __('Upcoming exams') }}</h3>
                        <p class="text-xs text-slate-500 mt-0.5">{{ __('Scheduled assessments & examinations') }}</p>
                    </div>
                    <a href="{{ route('admin.exams.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900 transition flex items-center gap-1">
                        {{ __('View all') }} &rarr;
                    </a>
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse ($upcoming_exams as $exam)
                        <div class="flex items-center justify-between py-3 first:pt-0 last:pb-0">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="flex flex-col items-center justify-center rounded-lg bg-slate-50 border border-slate-200/80 px-2.5 py-1 text-center shrink-0">
                                    <span class="text-[10px] font-semibold uppercase text-slate-400">{{ $exam->start_date->format('M') }}</span>
                                    <span class="text-sm font-bold text-slate-800 leading-none">{{ $exam->start_date->format('d') }}</span>
                                </div>
                                <div class="min-w-0">
                                    <a href="{{ route('admin.exams.show', $exam) }}" class="block truncate text-sm font-medium text-slate-900 hover:underline">
                                        {{ $exam->name }}
                                    </a>
                                    <div class="text-xs text-slate-500 mt-0.5">
                                        {{ $exam->academicSession?->name }} &bull; {{ $exam->start_date->format('Y-m-d') }}
                                    </div>
                                </div>
                            </div>
                            <span class="inline-flex shrink-0 items-center rounded-md bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-700">
                                {{ $exam->status->label() }}
                            </span>
                        </div>
                    @empty
                        <div class="py-8 text-center text-xs text-slate-400">
                            {{ __('No upcoming exams scheduled.') }}
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Recent Notices Widget -->
            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
                <div class="mb-4 flex items-center justify-between border-b border-slate-100 pb-3">
                    <div>
                        <h3 class="font-bold text-slate-900 text-sm tracking-tight">{{ __('Recent notices') }}</h3>
                        <p class="text-xs text-slate-500 mt-0.5">{{ __('Bulletin board announcements') }}</p>
                    </div>
                    <a href="{{ route('admin.notices.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900 transition flex items-center gap-1">
                        {{ __('Manage') }} &rarr;
                    </a>
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse ($notices as $notice)
                        <div class="flex items-center justify-between py-3 first:pt-0 last:pb-0">
                            <div class="min-w-0 pr-3">
                                <a href="{{ route('admin.notices.show', $notice) }}" class="block truncate text-sm font-medium text-slate-900 hover:underline">
                                    {{ $notice->title }}
                                </a>
                                <div class="text-xs text-slate-400 mt-0.5 flex items-center gap-2">
                                    <span>{{ $notice->published_at?->format('M j, Y') ?? __('Draft') }}</span>
                                    <span>&bull;</span>
                                    <span class="capitalize text-slate-600 font-medium">{{ $notice->audience->label() }}</span>
                                </div>
                            </div>
                            <a href="{{ route('admin.notices.show', $notice) }}" class="rounded-md p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-600 transition">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                                </svg>
                            </a>
                        </div>
                    @empty
                        <div class="py-8 text-center text-xs text-slate-400">
                            {{ __('No notices published yet.') }}
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
