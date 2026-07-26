<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Student Attendance Report') }}</h2>
            <a href="{{ route('admin.attendance.index') }}" class="text-sm text-gray-600 hover:text-gray-900">{{ __('Back') }}</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <form method="GET" action="{{ route('admin.attendance.reports.student') }}" class="bg-white shadow sm:rounded-lg p-4 grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="sm:col-span-3">
                    <x-input-label for="enrollment_id" :value="__('Enrollment')" />
                    <select id="enrollment_id" name="enrollment_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                        <option value="">{{ __('— Select student enrollment —') }}</option>
                        @foreach ($enrollments as $enrollment)
                            <option value="{{ $enrollment->id }}" @selected((int) ($filters['enrollment_id'] ?? 0) === $enrollment->id)>
                                {{ $enrollment->student->admission_no }} — {{ $enrollment->student->full_name }}
                                ({{ $enrollment->academicSession->name }}, {{ $enrollment->schoolClass->name }}-{{ $enrollment->section->name }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="from" :value="__('From')" />
                    <x-text-input id="from" name="from" type="date" class="mt-1 block w-full" :value="old('from', $filters['from'] ?? '')" />
                </div>
                <div>
                    <x-input-label for="to" :value="__('To')" />
                    <x-text-input id="to" name="to" type="date" class="mt-1 block w-full" :value="old('to', $filters['to'] ?? '')" />
                </div>
                <div class="flex items-end">
                    <x-primary-button>{{ __('Generate') }}</x-primary-button>
                </div>
            </form>

            @if (! $report)
                <div class="bg-white shadow sm:rounded-lg p-6 text-sm text-gray-600">
                    {{ __('Select an enrollment to view the student attendance history.') }}
                </div>
            @else
                <div class="bg-white shadow sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900">
                        {{ $report['student']->admission_no }} — {{ $report['student']->full_name }}
                    </h3>
                    <p class="mt-1 text-sm text-gray-600">
                        {{ $report['enrollment']->academicSession->name }} ·
                        {{ $report['enrollment']->schoolClass->name }}-{{ $report['enrollment']->section->name }} ·
                        {{ __('Roll') }} {{ $report['enrollment']->roll_no }}
                    </p>

                    <div class="mt-4 grid grid-cols-2 sm:grid-cols-4 gap-4">
                        @foreach ($statuses as $status)
                            <div>
                                <div class="text-xs uppercase tracking-wide text-gray-500">{{ $status->label() }}</div>
                                <div class="mt-1 text-xl font-semibold text-gray-900">{{ $report['summary'][$status->value] ?? 0 }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Date') }}</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Status') }}</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Remarks') }}</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Marked By') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($report['rows'] as $row)
                                <tr>
                                    <td class="px-6 py-4 text-sm text-gray-900">{{ $row->date->format('d M Y') }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $row->status->label() }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $row->remarks ?: '—' }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $row->marker->name }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-6 py-8 text-center text-sm text-gray-500">{{ __('No attendance records in this range.') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
