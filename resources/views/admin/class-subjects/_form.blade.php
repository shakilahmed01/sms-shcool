@csrf

<div>
    <x-input-label for="academic_session_id" :value="__('Academic Session')" />
    <select id="academic_session_id" name="academic_session_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
        @foreach ($sessions as $session)
            <option value="{{ $session->id }}" @selected((int) old('academic_session_id', $classSubject->academic_session_id ?? $currentSession?->id) === $session->id)>
                {{ $session->name }}{{ $session->is_current ? ' (current)' : '' }}
            </option>
        @endforeach
    </select>
    <x-input-error class="mt-2" :messages="$errors->get('academic_session_id')" />
</div>

<div>
    <x-input-label for="class_id" :value="__('Class')" />
    <select id="class_id" name="class_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
        @foreach ($classes as $class)
            <option value="{{ $class->id }}" @selected((int) old('class_id', $classSubject->class_id ?? 0) === $class->id)>{{ $class->name }}</option>
        @endforeach
    </select>
    <x-input-error class="mt-2" :messages="$errors->get('class_id')" />
</div>

<div>
    <x-input-label for="subject_id" :value="__('Subject')" />
    <select id="subject_id" name="subject_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
        @foreach ($subjects as $subject)
            <option value="{{ $subject->id }}" @selected((int) old('subject_id', $classSubject->subject_id ?? 0) === $subject->id)>{{ $subject->name }} ({{ $subject->code }})</option>
        @endforeach
    </select>
    <x-input-error class="mt-2" :messages="$errors->get('subject_id')" />
</div>

<div class="grid grid-cols-2 gap-4">
    <div>
        <x-input-label for="full_marks" :value="__('Full Marks')" />
        <x-text-input id="full_marks" name="full_marks" type="number" min="1" max="1000" class="mt-1 block w-full" :value="old('full_marks', $classSubject->full_marks ?? 100)" required />
        <x-input-error class="mt-2" :messages="$errors->get('full_marks')" />
    </div>
    <div>
        <x-input-label for="pass_marks" :value="__('Pass Marks')" />
        <x-text-input id="pass_marks" name="pass_marks" type="number" min="0" max="1000" class="mt-1 block w-full" :value="old('pass_marks', $classSubject->pass_marks ?? 33)" required />
        <x-input-error class="mt-2" :messages="$errors->get('pass_marks')" />
    </div>
</div>

<div class="flex items-center gap-4">
    <x-primary-button>{{ __('Save') }}</x-primary-button>
    <a href="{{ route('admin.class-subjects.index') }}" class="text-sm text-gray-600 hover:text-gray-900">{{ __('Cancel') }}</a>
</div>
