<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Marks') }}</h2>
                <p class="text-sm text-gray-500 mt-1">
                    {{ $exam->name }} · {{ $schedule->schoolClass->name }} · {{ $schedule->subject->name }}
                    ({{ __('Full') }} {{ $schedule->full_marks }})
                </p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.exams.show', $exam) }}" class="text-sm text-indigo-600 hover:text-indigo-900">{{ __('Back to exam') }}</a>
                @can('results.enter')
                    @if ($exam->allowsMarkEntry())
                        <a href="{{ route('admin.exams.schedules.marks.edit', [$exam, $schedule]) }}" class="inline-flex items-center px-4 py-2 bg-gray-800 rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                            {{ __('Enter / Edit Marks') }}
                        </a>
                    @endif
                @endcan
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <x-flash />

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Roll') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Student') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Marks') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Grade') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Remarks') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($enrollments as $enrollment)
                            @php $mark = $marks->get($enrollment->id); @endphp
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $enrollment->roll_no }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ $enrollment->student->full_name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ $mark?->marks_obtained ?? '—' }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $mark?->grade ?? '—' }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $mark?->remarks ?: '—' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-6 py-8 text-center text-sm text-gray-500">{{ __('No active enrollments for this class.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
