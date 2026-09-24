<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <x-page-header :title="__('Accountant Dashboard')" />
                <p class="text-xs text-slate-500 mt-1">{{ now()->format('l, F j, Y') }} &bull; {{ __('Financial summary and collections') }}</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.invoices.index') }}" class="sms-btn-secondary">
                    <svg class="h-4 w-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                    </svg>
                    <span>{{ __('Invoices') }}</span>
                </a>
                <a href="{{ route('admin.payments.create') }}" class="sms-btn-primary">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    <span>{{ __('Collect Payment') }}</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6 px-4 pb-12 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-xs">
            <div class="flex items-center gap-2">
                <span class="text-xs font-semibold text-slate-700 uppercase tracking-wider">{{ __('Financial Status') }}</span>
                <span class="text-slate-300">|</span>
                <span class="text-xs text-slate-600">
                    {{ __('Tracking fee payments, student balances, and overdue invoices.') }}
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
            <x-stat-card :label="__('Total dues')" :value="number_format($total_dues, 2)" :hint="__('Outstanding student balance')" :href="route('admin.invoices.index')" />
            <x-stat-card :label="__('Collected today')" :value="number_format($collections_today, 2)" :hint="__('Received on '.now()->format('M j'))" :href="route('admin.payments.index')" />
            <x-stat-card :label="__('Collected this month')" :value="number_format($collections_month, 2)" :hint="__('Month to date')" />
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <!-- Defaulters Widget -->
            <div class="rounded-xl border border-slate-200 bg-white shadow-xs overflow-hidden">
                <div class="border-b border-slate-100 px-6 py-4 flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-slate-900 text-sm tracking-tight">{{ __('Defaulters') }}</h3>
                        <p class="text-xs text-slate-500 mt-0.5">{{ __('Students with highest overdue balance') }}</p>
                    </div>
                    <a href="{{ route('admin.reports.fee-defaulters') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">
                        {{ __('Full report') }} &rarr;
                    </a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100 text-sm">
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($defaulters as $inv)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-6 py-3 font-medium text-slate-900">{{ $inv->enrollment?->student?->full_name ?? '—' }}</td>
                                    <td class="px-6 py-3 text-slate-500">{{ $inv->enrollment?->student?->admission_no ?? $inv->invoice_no }}</td>
                                    <td class="px-6 py-3 text-right font-semibold text-rose-600 tabular-nums">
                                        {{ number_format($inv->due, 2) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-8 text-center text-xs text-slate-400">
                                        {{ __('No fee defaulters recorded.') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Notices Widget -->
            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
                <div class="mb-4 flex items-center justify-between border-b border-slate-100 pb-3">
                    <div>
                        <h3 class="font-bold text-slate-900 text-sm tracking-tight">{{ __('Notice board') }}</h3>
                        <p class="text-xs text-slate-500 mt-0.5">{{ __('Institutional announcements') }}</p>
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
                            {{ __('No notices.') }}
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
