@csrf

@php
    $schedule = $schedule ?? null;
    $defaultClassId = old('class_id', $schedule?->class_id);
    $defaultSubjectId = old('subject_id', $schedule?->subject_id);
    $defaultFull = old('full_marks', $schedule?->full_marks ?? 100);
    $defaultPass = old('pass_marks', $schedule?->pass_marks ?? 33);
@endphp

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <x-input-label for="class_id" :value="__('Class')" />
        <select id="class_id" name="class_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
            @foreach ($classes as $class)
                <option value="{{ $class->id }}" @selected($defaultClassId == $class->id)>{{ $class->name }}</option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('class_id')" />
    </div>
    <div>
        <x-input-label for="subject_id" :value="__('Subject')" />
        <select id="subject_id" name="subject_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
            @foreach ($subjects as $subject)
                <option value="{{ $subject->id }}" @selected($defaultSubjectId == $subject->id)>{{ $subject->name }}</option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('subject_id')" />
    </div>
</div>

<div>
    <x-input-label for="exam_date" :value="__('Exam Date')" />
    <x-text-input id="exam_date" name="exam_date" type="date" class="mt-1 block w-full" :value="old('exam_date', $schedule?->exam_date?->format('Y-m-d') ?? $exam->start_date->format('Y-m-d'))" required />
    <x-input-error class="mt-2" :messages="$errors->get('exam_date')" />
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <x-input-label for="start_time" :value="__('Start Time')" />
        <x-text-input id="start_time" name="start_time" type="time" class="mt-1 block w-full" :value="old('start_time', $schedule?->start_time?->format('H:i') ?? '09:00')" required />
        <x-input-error class="mt-2" :messages="$errors->get('start_time')" />
    </div>
    <div>
        <x-input-label for="end_time" :value="__('End Time')" />
        <x-text-input id="end_time" name="end_time" type="time" class="mt-1 block w-full" :value="old('end_time', $schedule?->end_time?->format('H:i') ?? '11:00')" required />
        <x-input-error class="mt-2" :messages="$errors->get('end_time')" />
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <x-input-label for="full_marks" :value="__('Full Marks')" />
        <x-text-input id="full_marks" name="full_marks" type="number" step="0.01" min="0.01" class="mt-1 block w-full" :value="$defaultFull" required />
        <x-input-error class="mt-2" :messages="$errors->get('full_marks')" />
    </div>
    <div>
        <x-input-label for="pass_marks" :value="__('Pass Marks')" />
        <x-text-input id="pass_marks" name="pass_marks" type="number" step="0.01" min="0" class="mt-1 block w-full" :value="$defaultPass" required />
        <x-input-error class="mt-2" :messages="$errors->get('pass_marks')" />
    </div>
</div>

<div class="flex items-center gap-4">
    <x-primary-button>{{ __('Save') }}</x-primary-button>
    <a href="{{ route('admin.exams.show', $exam) }}" class="text-sm text-gray-600 hover:text-gray-900">{{ __('Cancel') }}</a>
</div>
