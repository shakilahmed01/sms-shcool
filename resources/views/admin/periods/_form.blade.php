@csrf

<div>
    <x-input-label for="name" :value="__('Name')" />
    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $period->name ?? '')" required autofocus placeholder="Period 1" />
    <x-input-error class="mt-2" :messages="$errors->get('name')" />
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <x-input-label for="start_time" :value="__('Start Time')" />
        <x-text-input id="start_time" name="start_time" type="time" class="mt-1 block w-full" :value="old('start_time', isset($period) ? $period->start_time->format('H:i') : '')" required />
        <x-input-error class="mt-2" :messages="$errors->get('start_time')" />
    </div>
    <div>
        <x-input-label for="end_time" :value="__('End Time')" />
        <x-text-input id="end_time" name="end_time" type="time" class="mt-1 block w-full" :value="old('end_time', isset($period) ? $period->end_time->format('H:i') : '')" required />
        <x-input-error class="mt-2" :messages="$errors->get('end_time')" />
    </div>
</div>

<div>
    <x-input-label for="sort_order" :value="__('Sort Order')" />
    <x-text-input id="sort_order" name="sort_order" type="number" min="0" max="255" class="mt-1 block w-full" :value="old('sort_order', $period->sort_order ?? 1)" required />
    <x-input-error class="mt-2" :messages="$errors->get('sort_order')" />
</div>

<div class="flex items-center gap-4">
    <x-primary-button>{{ __('Save') }}</x-primary-button>
    <a href="{{ route('admin.periods.index') }}" class="text-sm text-gray-600 hover:text-gray-900">{{ __('Cancel') }}</a>
</div>
