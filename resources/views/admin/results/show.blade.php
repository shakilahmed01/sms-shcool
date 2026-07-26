<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Results') }} — {{ $exam->name }}</h2>
                <p class="text-sm text-gray-500 mt-1">{{ $exam->status->label() }}</p>
            </div>
            <a href="{{ route('admin.exams.show', $exam) }}" class="text-sm text-indigo-600 hover:text-indigo-900">{{ __('Exam details') }}</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <form method="GET" action="{{ route('admin.results.show', $exam) }}" class="bg-white shadow sm:rounded-lg p-4 flex flex-wrap items-end gap-4">
                <div>
                    <x-input-label for="class_id" :value="__('Class')" />
                    <select id="class_id" name="class_id" class="mt-1 block border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                        @foreach ($classes as $class)
                            <option value="{{ $class->id }}" @selected($classId == $class->id)>{{ $class->name }}</option>
                        @endforeach
                    </select>
                </div>
                <x-primary-button>{{ __('Filter') }}</x-primary-button>
            </form>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Roll') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Student') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Section') }}</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Report Card') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($enrollments as $enrollment)
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $enrollment->roll_no }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ $enrollment->student->full_name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $enrollment->section->name }}</td>
                                <td class="px-6 py-4 text-sm text-right space-x-3">
                                    <a href="{{ route('admin.results.report-card', [$exam, $enrollment]) }}" class="text-indigo-600 hover:text-indigo-900">{{ __('View') }}</a>
                                    <a href="{{ route('admin.results.report-card.pdf', [$exam, $enrollment]) }}" class="text-indigo-600 hover:text-indigo-900">{{ __('PDF') }}</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-6 py-8 text-center text-sm text-gray-500">{{ __('No students in this class.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
