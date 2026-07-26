<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Accountant Dashboard') }}</h2></x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <x-stat-card :label="__('Total dues')" :value="number_format($total_dues, 2)" :href="route('admin.invoices.index')" />
                <x-stat-card :label="__('Collected today')" :value="number_format($collections_today, 2)" :href="route('admin.payments.index')" />
                <x-stat-card :label="__('Collected this month')" :value="number_format($collections_month, 2)" />
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white shadow sm:rounded-lg overflow-hidden">
                    <div class="px-6 py-4 border-b"><h3 class="font-semibold text-gray-900">{{ __('Defaulters') }}</h3></div>
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($defaulters as $invoice)
                                <tr>
                                    <td class="px-6 py-3">
                                        <a href="{{ route('admin.invoices.show', $invoice) }}" class="text-indigo-600 hover:text-indigo-900">{{ $invoice->enrollment->student->full_name }}</a>
                                        <div class="text-xs text-gray-500">{{ $invoice->invoice_no }} · {{ $invoice->enrollment->schoolClass->name }}-{{ $invoice->enrollment->section->name }}</div>
                                    </td>
                                    <td class="px-6 py-3 text-right font-medium">{{ number_format($invoice->due, 2) }}</td>
                                </tr>
                            @empty
                                <tr><td class="px-6 py-6 text-center text-gray-500">{{ __('No overdue invoices.') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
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
