<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Collect Payment') }}</h2></x-slot>
    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <form method="POST" action="{{ route('admin.payments.store') }}" class="space-y-6">
                    @csrf
                    <div>
                        <x-input-label for="invoice_id" :value="__('Invoice')" />
                        <select id="invoice_id" name="invoice_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                            @foreach ($openInvoices as $open)
                                <option value="{{ $open->id }}" @selected(old('invoice_id', $invoice?->id) == $open->id)
                                    data-due="{{ $open->due }}">
                                    {{ $open->invoice_no }} — {{ $open->enrollment->student->full_name }} (due {{ number_format($open->due, 2) }})
                                </option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('invoice_id')" />
                    </div>
                    @if ($invoice)
                        <p class="text-sm text-gray-600">{{ __('Remaining due') }}: <strong>{{ number_format($invoice->due, 2) }}</strong></p>
                    @endif
                    <div>
                        <x-input-label for="amount" :value="__('Amount')" />
                        <x-text-input id="amount" name="amount" type="number" step="0.01" min="0.01" class="mt-1 block w-full" :value="old('amount', $invoice?->due)" required />
                        <x-input-error class="mt-2" :messages="$errors->get('amount')" />
                    </div>
                    <div>
                        <x-input-label for="method" :value="__('Method')" />
                        <select id="method" name="method" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                            @foreach ($methods as $method)
                                <option value="{{ $method->value }}" @selected(old('method', 'cash') === $method->value)>{{ $method->label() }}</option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('method')" />
                    </div>
                    <div>
                        <x-input-label for="transaction_ref" :value="__('Transaction Ref')" />
                        <x-text-input id="transaction_ref" name="transaction_ref" type="text" class="mt-1 block w-full" :value="old('transaction_ref')" />
                    </div>
                    <div>
                        <x-input-label for="paid_at" :value="__('Paid At')" />
                        <x-text-input id="paid_at" name="paid_at" type="datetime-local" class="mt-1 block w-full" :value="old('paid_at', now()->format('Y-m-d\\TH:i'))" />
                    </div>
                    <div>
                        <x-input-label for="remarks" :value="__('Remarks')" />
                        <x-text-input id="remarks" name="remarks" type="text" class="mt-1 block w-full" :value="old('remarks')" />
                    </div>
                    <div class="flex items-center gap-4">
                        <x-primary-button>{{ __('Record Payment') }}</x-primary-button>
                        <a href="{{ route('admin.payments.index') }}" class="text-sm text-gray-600 hover:text-gray-900">{{ __('Cancel') }}</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
