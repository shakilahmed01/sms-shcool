<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Teacher Dashboard') }}</h2></x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <x-stat-card :label="__('My classes today')" :value="$classes->count()" :hint="$classes->join(', ') ?: __('None scheduled')" />
                <x-stat-card :label="__('Periods today')" :value="$timetable_today->count()" :href="route('admin.timetables.index')" />
                <x-stat-card :label="__('Pending attendance')" :value="$pending_attendance_groups" :hint="__('Class groups not fully marked')" :href="route('admin.attendance.create')" />
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white shadow sm:rounded-lg p-6">
                    <h3 class="font-semibold text-gray-900 mb-4">{{ __('Timetable today') }}</h3>
                    <ul class="space-y-3 text-sm">
                        @forelse ($timetable_today as $slot)
                            <li class="flex justify-between gap-4">
                                <span>{{ $slot->period->name }} · {{ $slot->schoolClass->name }}-{{ $slot->section->name }}</span>
                                <span class="text-gray-500">{{ $slot->subject->name }}</span>
                            </li>
                        @empty
                            <li class="text-gray-500">{{ __('No classes scheduled for today.') }}</li>
                        @endforelse
                    </ul>
                </div>
                <div class="bg-white shadow sm:rounded-lg p-6">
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
