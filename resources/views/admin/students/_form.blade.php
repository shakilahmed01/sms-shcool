@csrf

<div>
    <x-input-label for="admission_no" :value="__('Admission No')" />
    <x-text-input id="admission_no" name="admission_no" type="text" class="mt-1 block w-full" :value="old('admission_no', $student->admission_no ?? '')" required autofocus />
    <x-input-error class="mt-2" :messages="$errors->get('admission_no')" />
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <x-input-label for="first_name" :value="__('First Name')" />
        <x-text-input id="first_name" name="first_name" type="text" class="mt-1 block w-full" :value="old('first_name', $student->first_name ?? '')" required />
        <x-input-error class="mt-2" :messages="$errors->get('first_name')" />
    </div>
    <div>
        <x-input-label for="last_name" :value="__('Last Name')" />
        <x-text-input id="last_name" name="last_name" type="text" class="mt-1 block w-full" :value="old('last_name', $student->last_name ?? '')" required />
        <x-input-error class="mt-2" :messages="$errors->get('last_name')" />
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <x-input-label for="dob" :value="__('Date of Birth')" />
        <x-text-input id="dob" name="dob" type="date" class="mt-1 block w-full" :value="old('dob', isset($student) && $student->dob ? $student->dob->format('Y-m-d') : '')" />
        <x-input-error class="mt-2" :messages="$errors->get('dob')" />
    </div>
    <div>
        <x-input-label for="gender" :value="__('Gender')" />
        <select id="gender" name="gender" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
            <option value="">{{ __('— Select —') }}</option>
            @foreach ($genders as $gender)
                <option value="{{ $gender->value }}" @selected(old('gender', isset($student) ? $student->gender?->value : '') === $gender->value)>
                    {{ $gender->label() }}
                </option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('gender')" />
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <x-input-label for="blood_group" :value="__('Blood Group')" />
        <x-text-input id="blood_group" name="blood_group" type="text" class="mt-1 block w-full" :value="old('blood_group', $student->blood_group ?? '')" placeholder="A+" />
        <x-input-error class="mt-2" :messages="$errors->get('blood_group')" />
    </div>
    <div>
        <x-input-label for="status" :value="__('Status')" />
        <select id="status" name="status" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
            @foreach ($statuses as $status)
                <option value="{{ $status->value }}" @selected(old('status', isset($student) ? $student->status->value : \App\Enums\StudentStatus::Active->value) === $status->value)>
                    {{ $status->label() }}
                </option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('status')" />
    </div>
</div>

<div>
    <x-input-label for="address" :value="__('Address')" />
    <textarea id="address" name="address" rows="3" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('address', $student->address ?? '') }}</textarea>
    <x-input-error class="mt-2" :messages="$errors->get('address')" />
</div>

<div>
    <x-input-label for="photo" :value="__('Photo')" />
    @isset($student)
        @if ($student->photo)
            <img src="{{ Storage::url($student->photo) }}" alt="{{ __('Current photo') }}" class="mt-2 h-20 w-20 rounded object-cover">
        @endif
    @endisset
    <input id="photo" name="photo" type="file" accept="image/*"
        class="mt-2 block w-full text-sm text-gray-600 file:me-4 file:rounded-md file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100" />
    <p class="mt-1 text-xs text-gray-500">{{ __('Optional. Max 2 MB.') }}</p>
    <x-input-error class="mt-2" :messages="$errors->get('photo')" />
</div>

<div class="border-t border-gray-200 pt-6 space-y-6">
    <div>
        <h3 class="text-sm font-medium text-gray-900">{{ __('Optional login account') }}</h3>
        <p class="mt-1 text-xs text-gray-500">{{ __('Provide an email to create or update a student user account. Password is optional and defaults when creating a new account.') }}</p>
    </div>

    <div>
        <x-input-label for="email" :value="__('Email')" />
        <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $student->user->email ?? '')" />
        <x-input-error class="mt-2" :messages="$errors->get('email')" />
    </div>

    <div>
        <x-input-label for="name" :value="__('Account Name')" />
        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $student->user->name ?? '')" />
        <p class="mt-1 text-xs text-gray-500">{{ __("Defaults to the student's full name if left blank.") }}</p>
        <x-input-error class="mt-2" :messages="$errors->get('name')" />
    </div>

    <div>
        <x-input-label for="password" :value="__('Password')" />
        <x-text-input id="password" name="password" type="password" class="mt-1 block w-full" autocomplete="new-password" />
        <p class="mt-1 text-xs text-gray-500">
            @isset($student)
                {{ __('Leave blank to keep the current password.') }}
            @else
                {{ __('Optional when creating an account.') }}
            @endisset
        </p>
        <x-input-error class="mt-2" :messages="$errors->get('password')" />
    </div>

    <div>
        <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
        <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full" autocomplete="new-password" />
    </div>
</div>

<div class="flex items-center gap-4">
    <x-primary-button>{{ __('Save') }}</x-primary-button>
    <a href="{{ route('admin.students.index') }}" class="text-sm text-gray-600 hover:text-gray-900">{{ __('Cancel') }}</a>
</div>
