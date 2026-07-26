<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $exam->name }}</h2>
                <p class="text-sm text-gray-500 mt-1">
                    {{ $exam->academicSession->name }} · {{ $exam->start_date->format('Y-m-d') }} → {{ $exam->end_date->format('Y-m-d') }}
                    · <span class="font-medium">{{ $exam->status->label() }}</span>
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                @can('exams.manage')
                    @if (! $exam->isPublished())
                        <a href="{{ route('admin.exams.edit', $exam) }}" class="text-sm text-indigo-600 hover:text-indigo-900">{{ __('Edit') }}</a>
                        <a href="{{ route('admin.exams.schedules.create', $exam) }}" class="inline-flex items-center px-3 py-2 bg-gray-800 rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                            {{ __('Add Schedule') }}
                        </a>
                    @endif
                    @if ($exam->status === \App\Enums\ExamStatus::Draft)
                        <form method="POST" action="{{ route('admin.exams.activate', $exam) }}">
                            @csrf
                            <x-primary-button>{{ __('Activate') }}</x-primary-button>
                        </form>
                    @endif
                @endcan
                @can('results.publish')
                    @if ($exam->status === \App\Enums\ExamStatus::Active)
                        <form method="POST" action="{{ route('admin.exams.publish', $exam) }}">
                            @csrf
                            <x-primary-button>{{ __('Publish Results') }}</x-primary-button>
                        </form>
                    @elseif ($exam->isPublished())
                        <form method="POST" action="{{ route('admin.exams.unpublish', $exam) }}">
                            @csrf
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50">{{ __('Unpublish') }}</button>
                        </form>
                    @endif
                @endcan
                <a href="{{ route('admin.results.show', $exam) }}" class="text-sm text-indigo-600 hover:text-indigo-900">{{ __('Results') }}</a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash />

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Class') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Subject') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Date') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Time') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Marks') }}</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($schedules as $schedule)
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ $schedule->schoolClass->name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ $schedule->subject->name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $schedule->exam_date->format('Y-m-d') }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $schedule->start_time->format('H:i') }}–{{ $schedule->end_time->format('H:i') }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $schedule->full_marks }} / pass {{ $schedule->pass_marks }}</td>
                                <td class="px-6 py-4 text-sm text-right space-x-2 whitespace-nowrap">
                                    @canany(['results.view', 'results.enter'])
                                        <a href="{{ route('admin.exams.schedules.marks.index', [$exam, $schedule]) }}" class="text-indigo-600 hover:text-indigo-900">{{ __('Marks') }}</a>
                                    @endcanany
                                    @can('results.enter')
                                        @if ($exam->allowsMarkEntry())
                                            <a href="{{ route('admin.exams.schedules.marks.edit', [$exam, $schedule]) }}" class="text-indigo-600 hover:text-indigo-900">{{ __('Enter') }}</a>
                                        @endif
                                    @endcan
                                    @can('exams.manage')
                                        @if (! $exam->isPublished())
                                            <a href="{{ route('admin.exams.schedules.edit', [$exam, $schedule]) }}" class="text-indigo-600 hover:text-indigo-900">{{ __('Edit') }}</a>
                                            <form method="POST" action="{{ route('admin.exams.schedules.destroy', [$exam, $schedule]) }}" class="inline" onsubmit="return confirm('Delete this schedule?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900">{{ __('Delete') }}</button>
                                            </form>
                                        @endif
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-6 py-8 text-center text-sm text-gray-500">{{ __('No schedules yet.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @can('exams.manage')
                @if (! $exam->isPublished())
                    <form method="POST" action="{{ route('admin.exams.destroy', $exam) }}" onsubmit="return confirm('Delete this exam and all schedules/marks?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-sm text-red-600 hover:text-red-900">{{ __('Delete exam') }}</button>
                    </form>
                @endif
            @endcan
        </div>
    </div>
</x-app-layout>
