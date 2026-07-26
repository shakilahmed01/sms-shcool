<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Attendance') }}</h2>
            <div class="flex items-center gap-3">
                @can('attendance.report')
                    <a href="{{ route('admin.attendance.reports.daily') }}" class="text-sm text-indigo-600 hover:text-indigo-900">{{ __('Daily') }}</a>
                    <a href="{{ route('admin.attendance.reports.monthly') }}" class="text-sm text-indigo-600 hover:text-indigo-900">{{ __('Monthly') }}</a>
                    <a href="{{ route('admin.attendance.reports.student') }}" class="text-sm text-indigo-600 hover:text-indigo-900">{{ __('Student') }}</a>
                @endcan
                @can('attendance.mark')
                    <a href="{{ route('admin.attendance.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                        {{ __('Mark Attendance') }}
                    </a>
                @endcan
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash />

            <form method="GET" action="{{ route('admin.attendance.index') }}" class="bg-white shadow sm:rounded-lg p-4 flex flex-wrap items-end gap-4">
                <div>
                    <x-input-label for="date" :value="__('Date')" />
                    <x-text-input id="date" name="date" type="date" class="mt-1 block" :value="$date" required />
                </div>
                <x-primary-button>{{ __('Filter') }}</x-primary-button>
            </form>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Student') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Class') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Status') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Marked By') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Remarks') }}</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($records as $record)
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-900">
                                    {{ $record->enrollment->student->admission_no }} — {{ $record->enrollment->student->full_name }}
                                    <div class="text-xs text-gray-500">{{ __('Roll') }} {{ $record->enrollment->roll_no }}</div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ $record->enrollment->schoolClass->name }}-{{ $record->enrollment->section->name }}
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="inline-flex rounded-full bg-gray-100 px-2 py-1 text-xs font-semibold text-gray-800">
                                        {{ $record->status->label() }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $record->marker->name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $record->remarks ?: '—' }}</td>
                                <td class="px-6 py-4 text-sm text-right">
                                    @can('delete', $record)
                                        <form method="POST" action="{{ route('admin.attendance.destroy', $record) }}" class="inline" onsubmit="return confirm('Delete this attendance record?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900">{{ __('Delete') }}</button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-6 py-8 text-center text-sm text-gray-500">{{ __('No attendance records for this date.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
