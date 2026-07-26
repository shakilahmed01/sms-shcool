<x-app-layout>
    <x-slot name="header">
        <x-page-header :title="__('Accountant Dashboard')" />
    </x-slot>

    <div class="space-y-6 px-4 pb-8 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <x-stat-card :label="__('Total dues')" :value="number_format($total_dues, 2)" :href="route('admin.invoices.index')" />
            <x-stat-card :label="__('Collected today')" :value="number_format($collections_today, 2)" :href="route('admin.payments.index')" />
            <x-stat-card :label="__('Collected this month')" :value="number_format($collections_month, 2)" />
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <div class="sms-panel overflow-hidden">
                <div class="border-b border-slate-200 px-6 py-4">
                    <h3 class="font-semibold text-slate-900">{{ __('Defaulters') }}</h3>
                </div>
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <tbody class="divide-y divide-slate-200">
                        @forelse ($defaulters as $invoice)
                            <tr>
                                <td class="px-6 py-3">
                                    <a href="{{ route('admin.invoices.show', $invoice) }}" class="sms-link">{{ $invoice->enrollment->student->full_name }}</a>
                                    <div class="text-xs text-slate-500">{{ $invoice->invoice_no }} · {{ $invoice->enrollment->schoolClass->name }}-{{ $invoice->enrollment->section->name }}</div>
                                </td>
                                <td class="px-6 py-3 text-right font-medium">{{ number_format($invoice->due, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td class="px-6 py-6 text-center text-slate-500">{{ __('No overdue invoices.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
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
                        </li>
                    @empty
                        <li class="text-slate-500">{{ __('No notices.') }}</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>
