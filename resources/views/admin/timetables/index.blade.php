<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Timetable') }}</h2>
            <div class="flex items-center gap-3">
                @can('timetable.manage')
                    <a href="{{ route('admin.periods.index') }}" class="text-sm text-indigo-600 hover:text-indigo-900">{{ __('Periods') }}</a>
                    <a href="{{ route('admin.timetables.create', ['academic_session_id' => $sessionId, 'class_id' => $classId, 'section_id' => $sectionId]) }}" class="inline-flex items-center px-4 py-2 bg-gray-800 rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                        {{ __('Add Entry') }}
                    </a>
                @endcan
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash />

            <form method="GET" action="{{ route('admin.timetables.index') }}" class="bg-white shadow sm:rounded-lg p-4 flex flex-wrap items-end gap-4">
                <div>
                    <x-input-label for="academic_session_id" :value="__('Session')" />
                    <select id="academic_session_id" name="academic_session_id" class="mt-1 block border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                        @foreach ($sessions as $session)
                            <option value="{{ $session->id }}" @selected($sessionId == $session->id)>{{ $session->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="class_id" :value="__('Class')" />
                    <select id="class_id" name="class_id" class="mt-1 block border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                        @foreach ($classes as $class)
                            <option value="{{ $class->id }}" @selected($classId == $class->id)>{{ $class->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="section_id" :value="__('Section')" />
                    <select id="section_id" name="section_id" class="mt-1 block border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                        @foreach ($sections as $section)
                            <option value="{{ $section->id }}" @selected($sectionId == $section->id)>{{ $section->name }}</option>
                        @endforeach
                    </select>
                </div>
                <x-primary-button>{{ __('View') }}</x-primary-button>
            </form>

            <div class="bg-white overflow-x-auto shadow-sm sm:rounded-lg">
                @if ($grid['periods']->isEmpty())
                    <p class="px-6 py-8 text-center text-sm text-gray-500">{{ __('No periods configured. Create periods first.') }}</p>
                @else
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider sticky left-0 bg-gray-50">{{ __('Period') }}</th>
                                @foreach ($grid['days'] as $day)
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">{{ $day->label() }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach ($grid['periods'] as $period)
                                <tr>
                                    <td class="px-4 py-3 whitespace-nowrap sticky left-0 bg-white">
                                        <div class="font-medium text-gray-900">{{ $period->name }}</div>
                                        <div class="text-xs text-gray-500">{{ $period->start_time->format('H:i') }}–{{ $period->end_time->format('H:i') }}</div>
                                    </td>
                                    @foreach ($grid['days'] as $day)
                                        @php $entry = $grid['cells'][$day->value][$period->id] ?? null; @endphp
                                        <td class="px-4 py-3 align-top min-w-[9rem]">
                                            @if ($entry)
                                                <div class="font-medium text-gray-900">{{ $entry->subject->name }}</div>
                                                <div class="text-xs text-gray-600">{{ $entry->teacher->user->name }}</div>
                                                @if ($entry->room)
                                                    <div class="text-xs text-gray-500">{{ $entry->room }}</div>
                                                @endif
                                                @can('timetable.manage')
                                                    <div class="mt-1 space-x-2">
                                                        <a href="{{ route('admin.timetables.edit', $entry) }}" class="text-xs text-indigo-600 hover:text-indigo-900">{{ __('Edit') }}</a>
                                                        <form method="POST" action="{{ route('admin.timetables.destroy', $entry) }}" class="inline" onsubmit="return confirm('Delete this entry?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="text-xs text-red-600 hover:text-red-900">{{ __('Delete') }}</button>
                                                        </form>
                                                    </div>
                                                @endcan
                                            @else
                                                @can('timetable.manage')
                                                    <a href="{{ route('admin.timetables.create', [
                                                        'academic_session_id' => $sessionId,
                                                        'class_id' => $classId,
                                                        'section_id' => $sectionId,
                                                        'day_of_week' => $day->value,
                                                        'period_id' => $period->id,
                                                    ]) }}" class="text-xs text-gray-400 hover:text-indigo-600">{{ __('+ Add') }}</a>
                                                @else
                                                    <span class="text-xs text-gray-300">—</span>
                                                @endcan
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
