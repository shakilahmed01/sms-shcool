@csrf

<div>
    <x-input-label for="name" :value="__('Name')" />
    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $teacher->user->name ?? '')" required autofocus />
    <x-input-error class="mt-2" :messages="$errors->get('name')" />
</div>

<div>
    <x-input-label for="email" :value="__('Email')" />
    <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $teacher->user->email ?? '')" required />
    <x-input-error class="mt-2" :messages="$errors->get('email')" />
</div>

<div>
    <x-input-label for="password" :value="__('Password')" />
    <x-text-input id="password" name="password" type="password" class="mt-1 block w-full" autocomplete="new-password" />
    <p class="mt-1 text-xs text-gray-500">
        @isset($teacher)
            {{ __('Leave blank to keep the current password.') }}
        @else
            {{ __('Optional. If left blank, a default password is assigned.') }}
        @endisset
    </p>
    <x-input-error class="mt-2" :messages="$errors->get('password')" />
</div>

<div>
    <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
    <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full" autocomplete="new-password" />
</div>

<div>
    <x-input-label for="employee_no" :value="__('Employee No')" />
    <x-text-input id="employee_no" name="employee_no" type="text" class="mt-1 block w-full" :value="old('employee_no', $teacher->employee_no ?? '')" required />
    <x-input-error class="mt-2" :messages="$errors->get('employee_no')" />
</div>

<div>
    <x-input-label for="phone" :value="__('Phone')" />
    <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" :value="old('phone', $teacher->phone ?? '')" />
    <x-input-error class="mt-2" :messages="$errors->get('phone')" />
</div>

<div>
    <x-input-label for="join_date" :value="__('Join Date')" />
    <x-text-input id="join_date" name="join_date" type="date" class="mt-1 block w-full" :value="old('join_date', isset($teacher) && $teacher->join_date ? $teacher->join_date->format('Y-m-d') : '')" />
    <x-input-error class="mt-2" :messages="$errors->get('join_date')" />
</div>

<div>
    <x-input-label for="status" :value="__('Status')" />
    <select id="status" name="status" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
        @foreach ($statuses as $status)
            <option value="{{ $status->value }}" @selected(old('status', isset($teacher) ? $teacher->status->value : \App\Enums\TeacherStatus::Active->value) === $status->value)>
                {{ $status->label() }}
            </option>
        @endforeach
    </select>
    <x-input-error class="mt-2" :messages="$errors->get('status')" />
</div>

<div class="flex items-center gap-4">
    <x-primary-button>{{ __('Save') }}</x-primary-button>
    <a href="{{ route('admin.teachers.index') }}" class="text-sm text-gray-600 hover:text-gray-900">{{ __('Cancel') }}</a>
</div>
