<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Admin Dashboard') }}</h2></x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <x-stat-card :label="__('Pending admissions')" :value="$pending_admissions" :href="route('admin.admissions.index', ['status' => 'pending'])" />
                <x-stat-card :label="__('Fees collected today')" :value="number_format($fees_collected_today, 2)" :href="route('admin.payments.index')" />
                <x-stat-card :label="__('Attendance today')" :value="$attendance_percent !== null ? $attendance_percent.'%' : '—'" :hint="$attendance_marked.' '.__('records marked')" :href="route('admin.attendance.index')" />
                <x-stat-card :label="__('Open invoices')" :value="$open_invoices" :href="route('admin.invoices.index')" />
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white shadow sm:rounded-lg p-6">
                    <h3 class="font-semibold text-gray-900 mb-4">{{ __('Upcoming exams') }}</h3>
                    <ul class="space-y-3 text-sm">
                        @forelse ($upcoming_exams as $exam)
                            <li class="flex justify-between gap-4">
                                <a href="{{ route('admin.exams.show', $exam) }}" class="text-indigo-600 hover:text-indigo-900">{{ $exam->name }}</a>
                                <span class="text-gray-500">{{ $exam->start_date->format('Y-m-d') }} · {{ $exam->status->label() }}</span>
                            </li>
                        @empty
                            <li class="text-gray-500">{{ __('No upcoming exams.') }}</li>
                        @endforelse
                    </ul>
                </div>
                <div class="bg-white shadow sm:rounded-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-semibold text-gray-900">{{ __('Recent notices') }}</h3>
                        <a href="{{ route('admin.notices.index') }}" class="text-sm text-indigo-600 hover:text-indigo-900">{{ __('Manage') }}</a>
                    </div>
                    <ul class="space-y-3 text-sm">
                        @forelse ($notices as $notice)
                            <li>
                                <a href="{{ route('admin.notices.show', $notice) }}" class="text-indigo-600 hover:text-indigo-900">{{ $notice->title }}</a>
                                <div class="text-gray-500">{{ $notice->published_at?->format('Y-m-d') ?? __('Draft') }}</div>
                            </li>
                        @empty
                            <li class="text-gray-500">{{ __('No notices yet.') }}</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
