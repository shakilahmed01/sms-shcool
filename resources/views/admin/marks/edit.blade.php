<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Enter Marks') }}</h2>
            <p class="text-sm text-gray-500 mt-1">
                {{ $exam->name }} · {{ $schedule->schoolClass->name }} · {{ $schedule->subject->name }}
                (0 – {{ $schedule->full_marks }})
            </p>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash />

            <form method="POST" action="{{ route('admin.exams.schedules.marks.update', [$exam, $schedule]) }}" class="bg-white shadow sm:rounded-lg overflow-hidden">
                @csrf
                @method('PUT')

                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Roll') }}</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Student') }}</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Marks Obtained') }}</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Remarks') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($enrollments as $i => $enrollment)
                            @php $mark = $marks->get($enrollment->id); @endphp
                            <tr>
                                <td class="px-4 py-3 text-sm text-gray-600">{{ $enrollment->roll_no }}</td>
                                <td class="px-4 py-3 text-sm text-gray-900">{{ $enrollment->student->full_name }}</td>
                                <td class="px-4 py-3">
                                    <input type="hidden" name="records[{{ $i }}][enrollment_id]" value="{{ $enrollment->id }}">
                                    <x-text-input
                                        name="records[{{ $i }}][marks_obtained]"
                                        type="number"
                                        step="0.01"
                                        min="0"
                                        max="{{ $schedule->full_marks }}"
                                        class="block w-28"
                                        :value="old('records.'.$i.'.marks_obtained', $mark?->marks_obtained ?? '')"
                                        required
                                    />
                                </td>
                                <td class="px-4 py-3">
                                    <x-text-input
                                        name="records[{{ $i }}][remarks]"
                                        type="text"
                                        class="block w-full"
                                        :value="old('records.'.$i.'.remarks', $mark?->remarks ?? '')"
                                    />
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-6 py-8 text-center text-sm text-gray-500">{{ __('No active enrollments for this class.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>

                @if ($enrollments->isNotEmpty())
                    <div class="px-4 py-4 border-t border-gray-200 flex items-center gap-4">
                        <x-primary-button>{{ __('Save Marks') }}</x-primary-button>
                        <a href="{{ route('admin.exams.schedules.marks.index', [$exam, $schedule]) }}" class="text-sm text-gray-600 hover:text-gray-900">{{ __('Cancel') }}</a>
                    </div>
                @endif
            </form>

            <x-input-error :messages="$errors->get('records')" />
        </div>
    </div>
</x-app-layout>
