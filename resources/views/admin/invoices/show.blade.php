<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $invoice->invoice_no }}</h2>
                <p class="text-sm text-gray-500 mt-1">
                    {{ $invoice->enrollment->student->full_name }} · {{ $invoice->enrollment->schoolClass->name }}-{{ $invoice->enrollment->section->name }}
                    · <span class="font-medium">{{ $invoice->status->label() }}</span>
                </p>
            </div>
            <div class="flex items-center gap-3">
                @can('payments.collect')
                    @if ($invoice->isOpen())
                        <a href="{{ route('admin.payments.create', ['invoice_id' => $invoice->id]) }}" class="inline-flex items-center px-4 py-2 bg-gray-800 rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">{{ __('Collect Payment') }}</a>
                    @endif
                @endcan
                @can('fees.manage')
                    @if ($invoice->status === \App\Enums\InvoiceStatus::Unpaid && (float) $invoice->paid === 0.0)
                        <form method="POST" action="{{ route('admin.invoices.destroy', $invoice) }}" onsubmit="return confirm('Cancel this invoice?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-sm text-red-600 hover:text-red-900">{{ __('Cancel invoice') }}</button>
                        </form>
                    @endif
                @endcan
            </div>
        </div>
    </x-slot>
    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash />
            <div class="bg-white shadow sm:rounded-lg p-6 grid grid-cols-2 sm:grid-cols-4 gap-4 text-sm">
                <div><div class="text-gray-500">{{ __('Total') }}</div><div class="font-semibold text-lg">{{ number_format($invoice->total, 2) }}</div></div>
                <div><div class="text-gray-500">{{ __('Paid') }}</div><div class="font-semibold text-lg">{{ number_format($invoice->paid, 2) }}</div></div>
                <div><div class="text-gray-500">{{ __('Due') }}</div><div class="font-semibold text-lg">{{ number_format($invoice->due, 2) }}</div></div>
                <div><div class="text-gray-500">{{ __('Due Date') }}</div><div class="font-semibold text-lg">{{ $invoice->due_date?->format('Y-m-d') ?? '—' }}</div></div>
            </div>
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <h3 class="px-6 py-3 text-sm font-semibold text-gray-800 border-b">{{ __('Items') }}</h3>
                <table class="min-w-full divide-y divide-gray-200">
                    <tbody class="divide-y divide-gray-200">
                        @foreach ($invoice->items as $item)
                            <tr>
                                <td class="px-6 py-3 text-sm text-gray-900">{{ $item->description ?: $item->feeType->name }}</td>
                                <td class="px-6 py-3 text-sm text-right text-gray-900">{{ number_format($item->amount, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <h3 class="px-6 py-3 text-sm font-semibold text-gray-800 border-b">{{ __('Payments') }}</h3>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Date') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Amount') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Method') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Received By') }}</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($invoice->payments as $payment)
                            <tr>
                                <td class="px-6 py-3 text-sm text-gray-600">{{ $payment->paid_at->format('Y-m-d H:i') }}</td>
                                <td class="px-6 py-3 text-sm text-gray-900">{{ number_format($payment->amount, 2) }}</td>
                                <td class="px-6 py-3 text-sm text-gray-600">{{ $payment->method->label() }}</td>
                                <td class="px-6 py-3 text-sm text-gray-600">{{ $payment->receiver->name }}</td>
                                <td class="px-6 py-3 text-sm text-right space-x-2">
                                    <a href="{{ route('admin.payments.show', $payment) }}" class="text-indigo-600 hover:text-indigo-900">{{ __('View') }}</a>
                                    <a href="{{ route('admin.payments.receipt', $payment) }}" class="text-indigo-600 hover:text-indigo-900">{{ __('PDF') }}</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-6 py-6 text-center text-sm text-gray-500">{{ __('No payments yet.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
