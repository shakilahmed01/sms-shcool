@csrf

<div class="rounded-md bg-blue-50 border border-blue-100 p-4 text-sm text-blue-800">
    {{ __('Class and section must already be configured for the selected academic session (via Class Sections). The server will reject combinations that are not assigned to that session.') }}
</div>

<div>
    <x-input-label for="student_id" :value="__('Student')" />
    <select id="student_id" name="student_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
        <option value="">{{ __('— Select student —') }}</option>
        @foreach ($students as $student)
            <option value="{{ $student->id }}" @selected((int) old('student_id', $enrollment->student_id ?? 0) === $student->id)>
                {{ $student->admission_no }} — {{ $student->full_name }}
            </option>
        @endforeach
    </select>
    <x-input-error class="mt-2" :messages="$errors->get('student_id')" />
</div>

<div>
    <x-input-label for="academic_session_id" :value="__('Academic Session')" />
    <select id="academic_session_id" name="academic_session_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
        @foreach ($sessions as $session)
            <option value="{{ $session->id }}" @selected((int) old('academic_session_id', $enrollment->academic_session_id ?? $currentSession?->id) === $session->id)>
                {{ $session->name }}{{ $session->is_current ? ' (current)' : '' }}
            </option>
        @endforeach
    </select>
    <x-input-error class="mt-2" :messages="$errors->get('academic_session_id')" />
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <x-input-label for="class_id" :value="__('Class')" />
        <select id="class_id" name="class_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
            <option value="">{{ __('— Select class —') }}</option>
            @foreach ($classes as $class)
                <option value="{{ $class->id }}" @selected((int) old('class_id', $enrollment->class_id ?? 0) === $class->id)>{{ $class->name }}</option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('class_id')" />
    </div>
    <div>
        <x-input-label for="section_id" :value="__('Section')" />
        <select id="section_id" name="section_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
            <option value="">{{ __('— Select section —') }}</option>
            @foreach ($sections as $section)
                <option value="{{ $section->id }}" @selected((int) old('section_id', $enrollment->section_id ?? 0) === $section->id)>{{ $section->name }}</option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('section_id')" />
    </div>
</div>

<div>
    <x-input-label for="roll_no" :value="__('Roll No')" />
    <x-text-input id="roll_no" name="roll_no" type="text" class="mt-1 block w-full" :value="old('roll_no', $enrollment->roll_no ?? '')" required />
    <x-input-error class="mt-2" :messages="$errors->get('roll_no')" />
</div>

<div>
    <x-input-label for="status" :value="__('Status')" />
    <select id="status" name="status" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
        @foreach ($statuses as $status)
            <option value="{{ $status->value }}" @selected(old('status', isset($enrollment) ? $enrollment->status->value : \App\Enums\EnrollmentStatus::Active->value) === $status->value)>
                {{ $status->label() }}
            </option>
        @endforeach
    </select>
    <x-input-error class="mt-2" :messages="$errors->get('status')" />
</div>

<div class="flex items-center gap-4">
    <x-primary-button>{{ __('Save') }}</x-primary-button>
    <a href="{{ route('admin.enrollments.index') }}" class="text-sm text-gray-600 hover:text-gray-900">{{ __('Cancel') }}</a>
</div>
