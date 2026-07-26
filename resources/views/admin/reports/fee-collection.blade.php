<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Fee Collection') }}</h2>
            <a href="{{ route('admin.reports.index') }}" class="text-sm text-gray-600 hover:text-gray-900">{{ __('All Reports') }}</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <form method="GET" action="{{ route('admin.reports.fee-collection') }}" class="bg-white shadow sm:rounded-lg p-4 grid grid-cols-1 sm:grid-cols-4 gap-4">
                <div>
                    <x-input-label for="period" :value="__('Period')" />
                    <select id="period" name="period" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                        <option value="daily" @selected(($filters['period'] ?? 'daily') === 'daily')>{{ __('Daily') }}</option>
                        <option value="monthly" @selected(($filters['period'] ?? '') === 'monthly')>{{ __('Monthly') }}</option>
                    </select>
                </div>
                <div>
                    <x-input-label for="date" :value="__('Date (daily)')" />
                    <x-text-input id="date" name="date" type="date" class="mt-1 block w-full" :value="old('date', $filters['date'] ?? now()->toDateString())" />
                </div>
                <div>
                    <x-input-label for="month" :value="__('Month (monthly)')" />
                    <x-text-input id="month" name="month" type="month" class="mt-1 block w-full" :value="old('month', $filters['month'] ?? now()->format('Y-m'))" />
                </div>
                <div class="flex items-end">
                    <x-primary-button>{{ __('Generate') }}</x-primary-button>
                </div>
            </form>

            @include('admin.reports._export-buttons', ['ready' => (bool) $report])

            @if ($report)
                <div class="bg-white shadow sm:rounded-lg p-4 flex items-center justify-between">
                    <div class="text-sm text-gray-600">
                        {{ $report['from']->format('Y-m-d') }}
                        @if ($report['period'] === 'monthly')
                            — {{ $report['to']->format('Y-m-d') }}
                        @endif
                    </div>
                    <div class="text-sm font-semibold text-gray-900">{{ __('Total') }}: {{ number_format($report['total'], 2) }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Paid At') }}</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Invoice') }}</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Student') }}</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Amount') }}</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Method') }}</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Received By') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($report['payments'] as $payment)
                                <tr>
                                    <td class="px-4 py-3 text-sm text-gray-600">{{ $payment->paid_at?->format('Y-m-d H:i') }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-600">{{ $payment->invoice?->invoice_no }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-900">{{ $payment->invoice?->enrollment?->student?->full_name }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-900">{{ number_format((float) $payment->amount, 2) }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-600">{{ $payment->method?->label() }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-600">{{ $payment->receiver?->name }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="px-4 py-8 text-center text-sm text-gray-500">{{ __('No payments in this period.') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
