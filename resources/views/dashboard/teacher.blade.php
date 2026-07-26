<x-app-layout>
    <x-slot name="header">
        <x-page-header :title="__('Teacher Dashboard')" />
    </x-slot>

    <div class="space-y-6 px-4 pb-8 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <x-stat-card :label="__('My classes today')" :value="$classes->count()" :hint="$classes->join(', ') ?: __('None scheduled')" />
            <x-stat-card :label="__('Periods today')" :value="$timetable_today->count()" :href="route('admin.timetables.index')" />
            <x-stat-card :label="__('Pending attendance')" :value="$pending_attendance_groups" :hint="__('Class groups not fully marked')" :href="route('admin.attendance.create')" />
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <div class="sms-panel p-6">
                <h3 class="mb-4 font-semibold text-slate-900">{{ __('Timetable today') }}</h3>
                <ul class="space-y-3 text-sm">
                    @forelse ($timetable_today as $slot)
                        <li class="flex justify-between gap-4">
                            <span>{{ $slot->period->name }} · {{ $slot->schoolClass->name }}-{{ $slot->section->name }}</span>
                            <span class="text-slate-500">{{ $slot->subject->name }}</span>
                        </li>
                    @empty
                        <li class="text-slate-500">{{ __('No classes scheduled for today.') }}</li>
                    @endforelse
                </ul>
            </div>
            <div class="sms-panel p-6">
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
