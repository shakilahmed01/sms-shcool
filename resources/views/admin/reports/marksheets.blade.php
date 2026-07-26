<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Marksheets') }}</h2>
            <a href="{{ route('admin.reports.index') }}" class="text-sm text-gray-600 hover:text-gray-900">{{ __('All Reports') }}</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <form method="GET" action="{{ route('admin.reports.marksheets') }}" class="bg-white shadow sm:rounded-lg p-4 grid grid-cols-1 sm:grid-cols-4 gap-4">
                <div>
                    <x-input-label for="exam_id" :value="__('Exam')" />
                    <select id="exam_id" name="exam_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                        <option value="">{{ __('— Select —') }}</option>
                        @foreach ($exams as $exam)
                            <option value="{{ $exam->id }}" @selected((int) ($filters['exam_id'] ?? 0) === $exam->id)>
                                {{ $exam->name }} ({{ $exam->academicSession->name }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="class_id" :value="__('Class')" />
                    <select id="class_id" name="class_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                        <option value="">{{ __('— Select —') }}</option>
                        @foreach ($classes as $class)
                            <option value="{{ $class->id }}" @selected((int) ($filters['class_id'] ?? 0) === $class->id)>{{ $class->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="section_id" :value="__('Section')" />
                    <select id="section_id" name="section_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="">{{ __('All sections') }}</option>
                        @foreach ($sections as $section)
                            <option value="{{ $section->id }}" @selected((int) ($filters['section_id'] ?? 0) === $section->id)>{{ $section->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-end">
                    <x-primary-button>{{ __('Generate') }}</x-primary-button>
                </div>
            </form>

            @include('admin.reports._export-buttons', ['ready' => (bool) $report])

            @if ($report)
                <div class="bg-white shadow sm:rounded-lg p-4 text-sm text-gray-700">
                    <strong>{{ $report['exam']->name }}</strong> · {{ $report['exam']->academicSession->name }}
                    @if ($report['schedules']->isEmpty())
                        <div class="mt-2 text-amber-700">{{ __('No schedules found for this exam and class.') }}</div>
                    @endif
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Roll') }}</th>
                                <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Name') }}</th>
                                <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Sec') }}</th>
                                @foreach ($report['schedules'] as $schedule)
                                    <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase" title="{{ $schedule->subject->name }}">
                                        {{ $schedule->subject->code ?: $schedule->subject->name }}
                                    </th>
                                @endforeach
                                <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Total') }}</th>
                                <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase">%</th>
                                <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Grade') }}</th>
                                <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($report['students'] as $row)
                                <tr>
                                    <td class="px-3 py-2 text-gray-900">{{ $row['enrollment']->roll_no }}</td>
                                    <td class="px-3 py-2 text-gray-900 whitespace-nowrap">{{ $row['enrollment']->student->full_name }}</td>
                                    <td class="px-3 py-2 text-gray-600">{{ $row['enrollment']->section->name }}</td>
                                    @foreach ($report['schedules'] as $schedule)
                                        <td class="px-3 py-2 text-gray-600">{{ $row['marks'][$schedule->id] ?? '—' }}</td>
                                    @endforeach
                                    <td class="px-3 py-2 text-gray-900">{{ $row['total_obtained'] }}</td>
                                    <td class="px-3 py-2 text-gray-600">{{ $row['percent'] }}</td>
                                    <td class="px-3 py-2 text-gray-600">{{ $row['grade'] ?? '—' }}</td>
                                    <td class="px-3 py-2 text-right">
                                        @canany(['results.view', 'results.enter', 'results.publish'])
                                            <a href="{{ route('admin.results.report-card', [$report['exam'], $row['enrollment']]) }}" class="text-indigo-600 hover:text-indigo-900 text-xs">{{ __('Card') }}</a>
                                        @endcanany
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="{{ $report['schedules']->count() + 7 }}" class="px-4 py-8 text-center text-sm text-gray-500">{{ __('No students found.') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
