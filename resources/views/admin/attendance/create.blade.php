<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Mark Attendance') }}</h2>
            <a href="{{ route('admin.attendance.index') }}" class="text-sm text-gray-600 hover:text-gray-900">{{ __('Back') }}</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash />

            <form method="GET" action="{{ route('admin.attendance.create') }}" class="bg-white shadow sm:rounded-lg p-4 sm:p-6 grid grid-cols-1 sm:grid-cols-4 gap-4">
                <div>
                    <x-input-label for="date" :value="__('Date')" />
                    <x-text-input id="date" name="date" type="date" class="mt-1 block w-full" :value="old('date', $filters['date'])" required />
                </div>
                <div>
                    <x-input-label for="academic_session_id" :value="__('Session')" />
                    <select id="academic_session_id" name="academic_session_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                        @foreach ($sessions as $session)
                            <option value="{{ $session->id }}" @selected((int) $filters['academic_session_id'] === $session->id)>
                                {{ $session->name }}{{ $session->is_current ? ' (current)' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="class_id" :value="__('Class')" />
                    <select id="class_id" name="class_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                        <option value="">{{ __('— Select —') }}</option>
                        @foreach ($classes as $class)
                            <option value="{{ $class->id }}" @selected((int) $filters['class_id'] === $class->id)>{{ $class->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="section_id" :value="__('Section')" />
                    <select id="section_id" name="section_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                        <option value="">{{ __('— Select —') }}</option>
                        @foreach ($sections as $section)
                            <option value="{{ $section->id }}" @selected((int) $filters['section_id'] === $section->id)>{{ $section->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-4">
                    <x-primary-button>{{ __('Load Students') }}</x-primary-button>
                </div>
            </form>

            @if ($enrollments->isEmpty())
                <div class="bg-white shadow sm:rounded-lg p-6 text-sm text-gray-600">
                    {{ __('Select a session, class, and section with active enrollments to mark attendance.') }}
                </div>
            @else
                <form method="POST" action="{{ route('admin.attendance.store') }}" class="bg-white shadow sm:rounded-lg overflow-hidden">
                    @csrf
                    <input type="hidden" name="date" value="{{ $filters['date'] }}">
                    <input type="hidden" name="academic_session_id" value="{{ $filters['academic_session_id'] }}">
                    <input type="hidden" name="class_id" value="{{ $filters['class_id'] }}">
                    <input type="hidden" name="section_id" value="{{ $filters['section_id'] }}">

                    <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                        <div class="text-sm text-gray-600">
                            {{ $enrollments->count() }} {{ __('students') }} · {{ \Illuminate\Support\Carbon::parse($filters['date'])->format('d M Y') }}
                        </div>
                        <x-primary-button>{{ __('Save Attendance') }}</x-primary-button>
                    </div>

                    <x-input-error class="px-6 pt-4" :messages="$errors->get('records')" />

                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Roll') }}</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Student') }}</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Status') }}</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Remarks') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach ($enrollments as $index => $enrollment)
                                @php
                                    $existingRecord = $existing->get($enrollment->id);
                                    $oldStatus = old("records.$index.status", $existingRecord?->status?->value ?? \App\Enums\AttendanceStatus::Present->value);
                                    $oldRemarks = old("records.$index.remarks", $existingRecord?->remarks);
                                @endphp
                                <tr>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $enrollment->roll_no }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-900">
                                        {{ $enrollment->student->admission_no }} — {{ $enrollment->student->full_name }}
                                        <input type="hidden" name="records[{{ $index }}][enrollment_id]" value="{{ $enrollment->id }}">
                                    </td>
                                    <td class="px-6 py-4">
                                        <select name="records[{{ $index }}][status]" class="block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                            @foreach ($statuses as $status)
                                                <option value="{{ $status->value }}" @selected($oldStatus === $status->value)>{{ $status->label() }}</option>
                                            @endforeach
                                        </select>
                                        <x-input-error class="mt-2" :messages="$errors->get('records.'.$index.'.status')" />
                                    </td>
                                    <td class="px-6 py-4">
                                        <x-text-input name="records[{{ $index }}][remarks]" type="text" class="block w-full" :value="$oldRemarks" />
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="px-6 py-4 border-t border-gray-200 flex justify-end">
                        <x-primary-button>{{ __('Save Attendance') }}</x-primary-button>
                    </div>
                </form>
            @endif
        </div>
    </div>
</x-app-layout>
