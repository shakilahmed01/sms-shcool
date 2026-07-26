<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Fee Defaulters') }}</h2>
            <a href="{{ route('admin.reports.index') }}" class="text-sm text-gray-600 hover:text-gray-900">{{ __('All Reports') }}</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <form method="GET" action="{{ route('admin.reports.fee-defaulters') }}" class="bg-white shadow sm:rounded-lg p-4 grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <x-input-label for="academic_session_id" :value="__('Session')" />
                    <select id="academic_session_id" name="academic_session_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="">{{ __('All sessions') }}</option>
                        @foreach ($sessions as $session)
                            <option value="{{ $session->id }}" @selected((int) ($filters['academic_session_id'] ?? 0) === $session->id)>{{ $session->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="class_id" :value="__('Class')" />
                    <select id="class_id" name="class_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="">{{ __('All classes') }}</option>
                        @foreach ($classes as $class)
                            <option value="{{ $class->id }}" @selected((int) ($filters['class_id'] ?? 0) === $class->id)>{{ $class->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-end">
                    <x-primary-button>{{ __('Filter') }}</x-primary-button>
                </div>
            </form>

            @include('admin.reports._export-buttons', ['ready' => true])

            <div class="bg-white shadow sm:rounded-lg p-4 text-sm font-semibold text-gray-900">
                {{ __('Total due') }}: {{ number_format($report['total_due'], 2) }}
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Invoice') }}</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Student') }}</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Class') }}</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Due') }}</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Due Date') }}</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Status') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($report['invoices'] as $invoice)
                            <tr>
                                <td class="px-4 py-3 text-sm text-gray-600">{{ $invoice->invoice_no }}</td>
                                <td class="px-4 py-3 text-sm text-gray-900">{{ $invoice->enrollment->student->full_name }}</td>
                                <td class="px-4 py-3 text-sm text-gray-600">{{ $invoice->enrollment->schoolClass->name }}-{{ $invoice->enrollment->section->name }}</td>
                                <td class="px-4 py-3 text-sm text-gray-900">{{ number_format((float) $invoice->due, 2) }}</td>
                                <td class="px-4 py-3 text-sm text-gray-600">{{ $invoice->due_date?->format('Y-m-d') ?? '—' }}</td>
                                <td class="px-4 py-3 text-sm text-gray-600">{{ $invoice->status->label() }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-8 text-center text-sm text-gray-500">{{ __('No defaulters found.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
