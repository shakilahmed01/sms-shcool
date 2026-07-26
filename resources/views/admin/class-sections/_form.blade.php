@csrf

<div>
    <x-input-label for="academic_session_id" :value="__('Academic Session')" />
    <select id="academic_session_id" name="academic_session_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
        @foreach ($sessions as $session)
            <option value="{{ $session->id }}" @selected((int) old('academic_session_id', $classSection->academic_session_id ?? $currentSession?->id) === $session->id)>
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
            <option value="{{ $class->id }}" @selected((int) old('class_id', $classSection->class_id ?? 0) === $class->id)>{{ $class->name }}</option>
        @endforeach
    </select>
    <x-input-error class="mt-2" :messages="$errors->get('class_id')" />
</div>

<div>
    <x-input-label for="section_id" :value="__('Section')" />
    <select id="section_id" name="section_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
        @foreach ($sections as $section)
            <option value="{{ $section->id }}" @selected((int) old('section_id', $classSection->section_id ?? 0) === $section->id)>{{ $section->name }}</option>
        @endforeach
    </select>
    <x-input-error class="mt-2" :messages="$errors->get('section_id')" />
</div>

<div>
    <x-input-label for="capacity" :value="__('Capacity (optional)')" />
    <x-text-input id="capacity" name="capacity" type="number" min="1" max="1000" class="mt-1 block w-full" :value="old('capacity', $classSection->capacity ?? '')" />
    <x-input-error class="mt-2" :messages="$errors->get('capacity')" />
</div>

<div class="flex items-center gap-4">
    <x-primary-button>{{ __('Save') }}</x-primary-button>
    <a href="{{ route('admin.class-sections.index') }}" class="text-sm text-gray-600 hover:text-gray-900">{{ __('Cancel') }}</a>
</div>
