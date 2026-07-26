<x-app-layout>
    <x-slot name="header">
        <x-page-header :title="__('Admin Dashboard')" />
    </x-slot>

    <div class="space-y-6 px-4 pb-8 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <x-stat-card :label="__('Pending admissions')" :value="$pending_admissions" :href="route('admin.admissions.index', ['status' => 'pending'])" />
            <x-stat-card :label="__('Fees collected today')" :value="number_format($fees_collected_today, 2)" :href="route('admin.payments.index')" />
            <x-stat-card :label="__('Attendance today')" :value="$attendance_percent !== null ? $attendance_percent.'%' : '—'" :hint="$attendance_marked.' '.__('records marked')" :href="route('admin.attendance.index')" />
            <x-stat-card :label="__('Open invoices')" :value="$open_invoices" :href="route('admin.invoices.index')" />
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <div class="sms-panel p-6">
                <h3 class="mb-4 font-semibold text-slate-900">{{ __('Upcoming exams') }}</h3>
                <ul class="space-y-3 text-sm">
                    @forelse ($upcoming_exams as $exam)
                        <li class="flex justify-between gap-4">
                            <a href="{{ route('admin.exams.show', $exam) }}" class="sms-link">{{ $exam->name }}</a>
                            <span class="text-slate-500">{{ $exam->start_date->format('Y-m-d') }} · {{ $exam->status->label() }}</span>
                        </li>
                    @empty
                        <li class="text-slate-500">{{ __('No upcoming exams.') }}</li>
                    @endforelse
                </ul>
            </div>
            <div class="sms-panel p-6">
                <div class="mb-4 flex items-center justify-between">
                    <h3 class="font-semibold text-slate-900">{{ __('Recent notices') }}</h3>
                    <a href="{{ route('admin.notices.index') }}" class="text-sm sms-link">{{ __('Manage') }}</a>
                </div>
                <ul class="space-y-3 text-sm">
                    @forelse ($notices as $notice)
                        <li>
                            <a href="{{ route('admin.notices.show', $notice) }}" class="sms-link">{{ $notice->title }}</a>
                            <div class="text-slate-500">{{ $notice->published_at?->format('Y-m-d') ?? __('Draft') }}</div>
                        </li>
                    @empty
                        <li class="text-slate-500">{{ __('No notices yet.') }}</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>
