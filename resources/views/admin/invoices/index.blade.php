<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Invoices') }}</h2>
            @can('fees.manage')
                <a href="{{ route('admin.invoices.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">{{ __('Generate Invoices') }}</a>
            @endcan
        </div>
    </x-slot>
    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash />
            <form method="GET" action="{{ route('admin.invoices.index') }}" class="bg-white shadow sm:rounded-lg p-4 flex flex-wrap items-end gap-4">
                <div>
                    <x-input-label for="academic_session_id" :value="__('Session')" />
                    <select id="academic_session_id" name="academic_session_id" class="mt-1 block border-gray-300 rounded-md shadow-sm">
                        <option value="">{{ __('All') }}</option>
                        @foreach ($sessions as $session)
                            <option value="{{ $session->id }}" @selected(($filters['academic_session_id'] ?? null) == $session->id)>{{ $session->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="class_id" :value="__('Class')" />
                    <select id="class_id" name="class_id" class="mt-1 block border-gray-300 rounded-md shadow-sm">
                        <option value="">{{ __('All') }}</option>
                        @foreach ($classes as $class)
                            <option value="{{ $class->id }}" @selected(($filters['class_id'] ?? null) == $class->id)>{{ $class->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="status" :value="__('Status')" />
                    <select id="status" name="status" class="mt-1 block border-gray-300 rounded-md shadow-sm">
                        <option value="">{{ __('All') }}</option>
                        @foreach ($statuses as $status)
                            <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>{{ $status->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <x-primary-button>{{ __('Filter') }}</x-primary-button>
            </form>
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Invoice') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Student') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Total') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Due') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Status') }}</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($invoices as $invoice)
                            <tr>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $invoice->invoice_no }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ $invoice->enrollment->student->full_name }}
                                    <div class="text-xs text-gray-500">{{ $invoice->enrollment->schoolClass->name }}-{{ $invoice->enrollment->section->name }}</div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ number_format($invoice->total, 2) }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ number_format($invoice->due, 2) }}</td>
                                <td class="px-6 py-4 text-sm"><span class="inline-flex rounded-full bg-gray-100 px-2 py-1 text-xs font-semibold">{{ $invoice->status->label() }}</span></td>
                                <td class="px-6 py-4 text-sm text-right space-x-2">
                                    <a href="{{ route('admin.invoices.show', $invoice) }}" class="text-indigo-600 hover:text-indigo-900">{{ __('Open') }}</a>
                                    @can('payments.collect')
                                        @if ($invoice->isOpen())
                                            <a href="{{ route('admin.payments.create', ['invoice_id' => $invoice->id]) }}" class="text-indigo-600 hover:text-indigo-900">{{ __('Collect') }}</a>
                                        @endif
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-6 py-8 text-center text-sm text-gray-500">{{ __('No invoices found.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div>{{ $invoices->links() }}</div>
        </div>
    </div>
</x-app-layout>
