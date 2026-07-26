@csrf

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <x-input-label for="first_name" :value="__('First Name')" />
        <x-text-input id="first_name" name="first_name" type="text" class="mt-1 block w-full" :value="old('first_name', $admission->first_name ?? '')" required autofocus />
        <x-input-error class="mt-2" :messages="$errors->get('first_name')" />
    </div>
    <div>
        <x-input-label for="last_name" :value="__('Last Name')" />
        <x-text-input id="last_name" name="last_name" type="text" class="mt-1 block w-full" :value="old('last_name', $admission->last_name ?? '')" required />
        <x-input-error class="mt-2" :messages="$errors->get('last_name')" />
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <x-input-label for="dob" :value="__('Date of Birth')" />
        <x-text-input id="dob" name="dob" type="date" class="mt-1 block w-full" :value="old('dob', isset($admission) && $admission->dob ? $admission->dob->format('Y-m-d') : '')" />
        <x-input-error class="mt-2" :messages="$errors->get('dob')" />
    </div>
    <div>
        <x-input-label for="gender" :value="__('Gender')" />
        <select id="gender" name="gender" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
            <option value="">{{ __('— Select —') }}</option>
            @foreach ($genders as $gender)
                <option value="{{ $gender->value }}" @selected(old('gender', isset($admission) ? $admission->gender?->value : '') === $gender->value)>
                    {{ $gender->label() }}
                </option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('gender')" />
    </div>
</div>

<div>
    <x-input-label for="blood_group" :value="__('Blood Group')" />
    <x-text-input id="blood_group" name="blood_group" type="text" class="mt-1 block w-full" :value="old('blood_group', $admission->blood_group ?? '')" placeholder="A+" />
    <x-input-error class="mt-2" :messages="$errors->get('blood_group')" />
</div>

<div>
    <x-input-label for="address" :value="__('Address')" />
    <textarea id="address" name="address" rows="3" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('address', $admission->address ?? '') }}</textarea>
    <x-input-error class="mt-2" :messages="$errors->get('address')" />
</div>

<div>
    <x-input-label for="academic_session_id" :value="__('Academic Session')" />
    <select id="academic_session_id" name="academic_session_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
        @foreach ($sessions as $session)
            <option value="{{ $session->id }}" @selected((int) old('academic_session_id', $admission->academic_session_id ?? $currentSession?->id) === $session->id)>
                {{ $session->name }}{{ $session->is_current ? ' (current)' : '' }}
            </option>
        @endforeach
    </select>
    <x-input-error class="mt-2" :messages="$errors->get('academic_session_id')" />
</div>

<div>
    <x-input-label for="applied_class_id" :value="__('Applied Class')" />
    <select id="applied_class_id" name="applied_class_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
        <option value="">{{ __('— Select class —') }}</option>
        @foreach ($classes as $class)
            <option value="{{ $class->id }}" @selected((int) old('applied_class_id', $admission->applied_class_id ?? 0) === $class->id)>{{ $class->name }}</option>
        @endforeach
    </select>
    <x-input-error class="mt-2" :messages="$errors->get('applied_class_id')" />
</div>

<div>
    <x-input-label for="notes" :value="__('Notes')" />
    <textarea id="notes" name="notes" rows="3" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('notes', $admission->notes ?? '') }}</textarea>
    <x-input-error class="mt-2" :messages="$errors->get('notes')" />
</div>

<div class="flex items-center gap-4">
    <x-primary-button>{{ __('Save') }}</x-primary-button>
    <a href="{{ route('admin.admissions.index') }}" class="text-sm text-gray-600 hover:text-gray-900">{{ __('Cancel') }}</a>
</div>
