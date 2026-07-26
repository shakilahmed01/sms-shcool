<x-app-layout>
    <x-slot name="header">
        <x-page-header :title="__('Invoices')" :breadcrumbs="[['label' => __('Fees')], ['label' => __('Invoices')]]">
            <x-slot name="actions">
                @can('fees.manage')
                    <a href="{{ route('admin.invoices.create') }}" class="inline-flex items-center rounded-md bg-slate-800 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white hover:bg-slate-700">{{ __('Generate Invoices') }}</a>
                @endcan
            </x-slot>
        </x-page-header>
    </x-slot>
    <div class="space-y-4 px-4 pb-8 sm:px-6 lg:px-8">
        <x-filter-bar :action="route('admin.invoices.index')">
            <x-list-filters :filters="$filters" :sessions="$sessions" :classes="$classes" :search-placeholder="__('Invoice no or student')" />
            <div>
                <x-input-label for="status" :value="__('Status')" />
                <select id="status" name="status" class="sms-input">
                    <option value="">{{ __('All statuses') }}</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>{{ $status->label() }}</option>
                    @endforeach
                </select>
            </div>
        </x-filter-bar>
        <x-data-panel>
            @if ($invoices->hasPages())
                <x-slot name="footer">{{ $invoices->links() }}</x-slot>
            @endif
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Invoice') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Student') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Total') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Due') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Status') }}</th>
                        <th class="px-4 py-3 text-right text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($invoices as $invoice)
                        <tr class="hover:bg-slate-50/80">
                            <td class="px-4 py-3 text-sm font-medium text-slate-900 sm:px-6">{{ $invoice->invoice_no }}</td>
                            <td class="px-4 py-3 text-sm text-slate-600 sm:px-6">
                                {{ $invoice->enrollment->student->full_name }}
                                <div class="text-xs text-slate-500">{{ $invoice->enrollment->schoolClass->name }}-{{ $invoice->enrollment->section->name }}</div>
                            </td>
                            <td class="px-4 py-3 text-sm text-slate-900 sm:px-6">{{ number_format($invoice->total, 2) }}</td>
                            <td class="px-4 py-3 text-sm text-slate-900 sm:px-6">{{ number_format($invoice->due, 2) }}</td>
                            <td class="px-4 py-3 text-sm sm:px-6">
                                @php
                                    $tone = match ($invoice->status) {
                                        \App\Enums\InvoiceStatus::Paid => 'success',
                                        \App\Enums\InvoiceStatus::Partial => 'warning',
                                        \App\Enums\InvoiceStatus::Cancelled => 'neutral',
                                        default => 'danger',
                                    };
                                @endphp
                                <x-status-badge :status="$tone" :label="$invoice->status->label()" />
                            </td>
                            <td class="space-x-3 whitespace-nowrap px-4 py-3 text-right text-sm sm:px-6">
                                <a href="{{ route('admin.invoices.show', $invoice) }}" class="sms-link font-medium">{{ __('Open') }}</a>
                                @can('payments.collect')
                                    @if ($invoice->isOpen())
                                        <a href="{{ route('admin.payments.create', ['invoice_id' => $invoice->id]) }}" class="sms-link font-medium">{{ __('Collect') }}</a>
                                    @endif
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><x-empty-state :title="__('No invoices found')" :description="__('Try another session or generate invoices for a class.')" /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </x-data-panel>
    </div>
</x-app-layout>
