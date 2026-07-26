<x-app-layout>
    <x-slot name="header">
        <x-page-header :title="__('Payments')" :breadcrumbs="[['label' => __('Fees')], ['label' => __('Payments')]]">
            <x-slot name="actions">
                @can('payments.collect')
                    <a href="{{ route('admin.payments.create') }}" class="inline-flex items-center rounded-md bg-slate-800 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white hover:bg-slate-700">{{ __('Collect Payment') }}</a>
                @endcan
            </x-slot>
        </x-page-header>
    </x-slot>
    <div class="space-y-4 px-4 pb-8 sm:px-6 lg:px-8">
        <x-filter-bar :action="route('admin.payments.index')">
            <x-list-filters :filters="$filters" :show-session="false" :show-class="false" :search-placeholder="__('Invoice, student, or ref')" />
            <div>
                <x-input-label for="method" :value="__('Method')" />
                <select id="method" name="method" class="sms-input">
                    <option value="">{{ __('All methods') }}</option>
                    @foreach ($methods as $method)
                        <option value="{{ $method->value }}" @selected(($filters['method'] ?? '') === $method->value)>{{ $method->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <x-input-label for="from" :value="__('From')" />
                <x-text-input id="from" name="from" type="date" class="mt-1 block w-full" :value="$filters['from'] ?? ''" />
            </div>
            <div>
                <x-input-label for="to" :value="__('To')" />
                <x-text-input id="to" name="to" type="date" class="mt-1 block w-full" :value="$filters['to'] ?? ''" />
            </div>
        </x-filter-bar>
        <x-data-panel>
            @if ($payments->hasPages())
                <x-slot name="footer">{{ $payments->links() }}</x-slot>
            @endif
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Date') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Invoice') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Student') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Amount') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Method') }}</th>
                        <th class="px-4 py-3 text-right text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($payments as $payment)
                        <tr class="hover:bg-slate-50/80">
                            <td class="px-4 py-3 text-sm text-slate-600 sm:px-6">{{ $payment->paid_at->format('Y-m-d H:i') }}</td>
                            <td class="px-4 py-3 text-sm text-slate-900 sm:px-6">{{ $payment->invoice->invoice_no }}</td>
                            <td class="px-4 py-3 text-sm text-slate-600 sm:px-6">{{ $payment->invoice->enrollment->student->full_name }}</td>
                            <td class="px-4 py-3 text-sm text-slate-900 sm:px-6">{{ number_format($payment->amount, 2) }}</td>
                            <td class="px-4 py-3 text-sm text-slate-600 sm:px-6">{{ $payment->method->label() }}</td>
                            <td class="space-x-3 whitespace-nowrap px-4 py-3 text-right text-sm sm:px-6">
                                <a href="{{ route('admin.payments.show', $payment) }}" class="sms-link font-medium">{{ __('View') }}</a>
                                <a href="{{ route('admin.payments.receipt', $payment) }}" class="sms-link font-medium">{{ __('PDF') }}</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><x-empty-state :title="__('No payments found')" /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </x-data-panel>
    </div>
</x-app-layout>
