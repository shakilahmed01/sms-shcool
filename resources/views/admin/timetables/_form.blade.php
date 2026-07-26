@csrf

@php
    $timetable = $timetable ?? null;
    $defaults = $defaults ?? [];
@endphp

<div>
    <x-input-label for="academic_session_id" :value="__('Academic Session')" />
    <select id="academic_session_id" name="academic_session_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
        @foreach ($sessions as $session)
            <option value="{{ $session->id }}" @selected(old('academic_session_id', $timetable?->academic_session_id ?? ($defaults['academic_session_id'] ?? null)) == $session->id)>
                {{ $session->name }}@if ($session->is_current) ({{ __('Current') }})@endif
            </option>
        @endforeach
    </select>
    <x-input-error class="mt-2" :messages="$errors->get('academic_session_id')" />
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <x-input-label for="class_id" :value="__('Class')" />
        <select id="class_id" name="class_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
            @foreach ($classes as $class)
                <option value="{{ $class->id }}" @selected(old('class_id', $timetable?->class_id ?? ($defaults['class_id'] ?? null)) == $class->id)>{{ $class->name }}</option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('class_id')" />
    </div>
    <div>
        <x-input-label for="section_id" :value="__('Section')" />
        <select id="section_id" name="section_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
            @foreach ($sections as $section)
                <option value="{{ $section->id }}" @selected(old('section_id', $timetable?->section_id ?? ($defaults['section_id'] ?? null)) == $section->id)>{{ $section->name }}</option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('section_id')" />
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <x-input-label for="day_of_week" :value="__('Day')" />
        <select id="day_of_week" name="day_of_week" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
            @foreach ($days as $day)
                <option value="{{ $day->value }}" @selected(old('day_of_week', $timetable?->day_of_week?->value ?? ($defaults['day_of_week'] ?? 'monday')) === $day->value)>{{ $day->label() }}</option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('day_of_week')" />
    </div>
    <div>
        <x-input-label for="period_id" :value="__('Period')" />
        <select id="period_id" name="period_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
            @foreach ($periods as $period)
                <option value="{{ $period->id }}" @selected(old('period_id', $timetable?->period_id ?? ($defaults['period_id'] ?? null)) == $period->id)>
                    {{ $period->name }} ({{ $period->start_time->format('H:i') }}–{{ $period->end_time->format('H:i') }})
                </option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('period_id')" />
    </div>
</div>

<div>
    <x-input-label for="subject_id" :value="__('Subject')" />
    <select id="subject_id" name="subject_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
        @foreach ($subjects as $subject)
            <option value="{{ $subject->id }}" @selected(old('subject_id', $timetable?->subject_id) == $subject->id)>{{ $subject->name }} ({{ $subject->code }})</option>
        @endforeach
    </select>
    <x-input-error class="mt-2" :messages="$errors->get('subject_id')" />
</div>

<div>
    <x-input-label for="teacher_id" :value="__('Teacher')" />
    <select id="teacher_id" name="teacher_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
        @foreach ($teachers as $teacher)
            <option value="{{ $teacher->id }}" @selected(old('teacher_id', $timetable?->teacher_id) == $teacher->id)>
                {{ $teacher->user->name }} ({{ $teacher->employee_no }})
            </option>
        @endforeach
    </select>
    <x-input-error class="mt-2" :messages="$errors->get('teacher_id')" />
</div>

<div>
    <x-input-label for="room" :value="__('Room')" />
    <x-text-input id="room" name="room" type="text" class="mt-1 block w-full" :value="old('room', $timetable?->room ?? '')" placeholder="R101" />
    <x-input-error class="mt-2" :messages="$errors->get('room')" />
</div>

<div class="flex items-center gap-4">
    <x-primary-button>{{ __('Save') }}</x-primary-button>
    <a href="{{ route('admin.timetables.index', [
        'academic_session_id' => old('academic_session_id', $timetable?->academic_session_id ?? ($defaults['academic_session_id'] ?? null)),
        'class_id' => old('class_id', $timetable?->class_id ?? ($defaults['class_id'] ?? null)),
        'section_id' => old('section_id', $timetable?->section_id ?? ($defaults['section_id'] ?? null)),
    ]) }}" class="text-sm text-gray-600 hover:text-gray-900">{{ __('Cancel') }}</a>
</div>
