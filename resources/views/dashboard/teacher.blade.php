<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <x-page-header :title="__('Teacher Dashboard')" />
                <p class="text-xs text-slate-500 mt-1">{{ now()->format('l, F j, Y') }} &bull; {{ __('Schedule and class assignments') }}</p>
            </div>
            <a href="{{ route('admin.attendance.create') }}" class="sms-btn-primary">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
                <span>{{ __('Mark Attendance') }}</span>
            </a>
        </div>
    </x-slot>

    <div class="space-y-6 px-4 pb-12 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-xs">
            <div class="flex items-center gap-2">
                <span class="text-xs font-semibold text-slate-700 uppercase tracking-wider">{{ __('Overview') }}</span>
                <span class="text-slate-300">|</span>
                <span class="text-xs text-slate-600">
                    {{ __('Welcome back,') }} <strong class="text-slate-900">{{ Auth::user()->name }}</strong>. {{ __('You have') }} <strong class="text-slate-900">{{ $timetable_today->count() }} {{ __('periods') }}</strong> {{ __('scheduled today across') }} <strong class="text-slate-900">{{ $classes->count() }} {{ __('classes') }}</strong>.
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
            <x-stat-card :label="__('My classes today')" :value="$classes->count()" :hint="$classes->join(', ') ?: __('None scheduled')" />
            <x-stat-card :label="__('Periods today')" :value="$timetable_today->count()" :href="route('admin.timetables.index')" />
            <x-stat-card :label="__('Pending attendance')" :value="$pending_attendance_groups" :hint="__('Class groups not fully marked')" :href="route('admin.attendance.create')" />
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <!-- Timetable Today Widget -->
            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
                <div class="mb-4 flex items-center justify-between border-b border-slate-100 pb-3">
                    <div>
                        <h3 class="font-bold text-slate-900 text-sm tracking-tight">{{ __('Timetable today') }}</h3>
                        <p class="text-xs text-slate-500 mt-0.5">{{ __('Assigned class periods and rooms') }}</p>
                    </div>
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse ($timetable_today as $slot)
                        <div class="flex items-center justify-between py-3 first:pt-0 last:pb-0">
                            <div class="flex items-center gap-3">
                                <span class="inline-flex items-center rounded-md bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700">
                                    {{ $slot->period->name }}
                                </span>
                                <div>
                                    <div class="font-semibold text-slate-900 text-sm">
                                        {{ $slot->schoolClass->name }}-{{ $slot->section->name }}
                                    </div>
                                    <div class="text-xs text-slate-500">
                                        {{ $slot->subject->name }} {{ $slot->room ? '· Room '.$slot->room : '' }}
                                    </div>
                                </div>
                            </div>
                            <a href="{{ route('admin.attendance.create') }}" class="text-xs font-medium text-slate-600 hover:text-slate-900">
                                {{ __('Attendance') }} &rarr;
                            </a>
                        </div>
                    @empty
                        <div class="py-8 text-center text-xs text-slate-400">
                            {{ __('No classes scheduled for today.') }}
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Notice Board Widget -->
            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
                <div class="mb-4 flex items-center justify-between border-b border-slate-100 pb-3">
                    <div>
                        <h3 class="font-bold text-slate-900 text-sm tracking-tight">{{ __('Notice board') }}</h3>
                        <p class="text-xs text-slate-500 mt-0.5">{{ __('Staff announcements') }}</p>
                    </div>
                    <a href="{{ route('notices.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">
                        {{ __('All notices') }} &rarr;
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
