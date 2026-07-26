@csrf

<div>
    <x-input-label for="name" :value="__('Name')" />
    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $session->name ?? '')" required autofocus placeholder="2026-2027" />
    <x-input-error class="mt-2" :messages="$errors->get('name')" />
</div>

<div>
    <x-input-label for="start_date" :value="__('Start Date')" />
    <x-text-input id="start_date" name="start_date" type="date" class="mt-1 block w-full" :value="old('start_date', isset($session) ? $session->start_date->format('Y-m-d') : '')" required />
    <x-input-error class="mt-2" :messages="$errors->get('start_date')" />
</div>

<div>
    <x-input-label for="end_date" :value="__('End Date')" />
    <x-text-input id="end_date" name="end_date" type="date" class="mt-1 block w-full" :value="old('end_date', isset($session) ? $session->end_date->format('Y-m-d') : '')" required />
    <x-input-error class="mt-2" :messages="$errors->get('end_date')" />
</div>

<div class="block">
    <label for="is_current" class="inline-flex items-center">
        <input type="hidden" name="is_current" value="0">
        <input id="is_current" name="is_current" type="checkbox" value="1" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
            @checked(old('is_current', $session->is_current ?? false))>
        <span class="ms-2 text-sm text-gray-600">{{ __('Set as the current session') }}</span>
    </label>
    <x-input-error class="mt-2" :messages="$errors->get('is_current')" />
</div>

<div class="flex items-center gap-4">
    <x-primary-button>{{ __('Save') }}</x-primary-button>
    <a href="{{ route('admin.academic-sessions.index') }}" class="text-sm text-gray-600 hover:text-gray-900">{{ __('Cancel') }}</a>
</div>
