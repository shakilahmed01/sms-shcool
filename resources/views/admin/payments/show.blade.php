<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Payment') }} #{{ $payment->id }}</h2>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.payments.receipt', $payment) }}" class="inline-flex items-center px-4 py-2 bg-gray-800 rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">{{ __('Download Receipt') }}</a>
                <a href="{{ route('admin.invoices.show', $payment->invoice) }}" class="text-sm text-indigo-600 hover:text-indigo-900">{{ __('Invoice') }}</a>
            </div>
        </div>
    </x-slot>
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash />
            <div class="bg-white shadow sm:rounded-lg p-6 space-y-3 text-sm">
                <div class="flex justify-between"><span class="text-gray-500">{{ __('Invoice') }}</span><span>{{ $payment->invoice->invoice_no }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">{{ __('Student') }}</span><span>{{ $payment->invoice->enrollment->student->full_name }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">{{ __('Amount') }}</span><span class="font-semibold">{{ number_format($payment->amount, 2) }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">{{ __('Method') }}</span><span>{{ $payment->method->label() }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">{{ __('Paid At') }}</span><span>{{ $payment->paid_at->format('Y-m-d H:i') }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">{{ __('Received By') }}</span><span>{{ $payment->receiver->name }}</span></div>
                @if ($payment->transaction_ref)
                    <div class="flex justify-between"><span class="text-gray-500">{{ __('Ref') }}</span><span>{{ $payment->transaction_ref }}</span></div>
                @endif
                <div class="flex justify-between"><span class="text-gray-500">{{ __('Invoice remaining due') }}</span><span>{{ number_format($payment->invoice->due, 2) }}</span></div>
            </div>
            @can('delete', $payment)
                <form method="POST" action="{{ route('admin.payments.destroy', $payment) }}" onsubmit="return confirm('Reverse this payment?');">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-sm text-red-600 hover:text-red-900">{{ __('Reverse payment') }}</button>
                </form>
            @endcan
        </div>
    </div>
</x-app-layout>
