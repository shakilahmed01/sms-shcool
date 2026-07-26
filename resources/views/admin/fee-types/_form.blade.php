@csrf
@php $feeType = $feeType ?? null; @endphp
<div>
    <x-input-label for="name" :value="__('Name')" />
    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $feeType?->name ?? '')" required autofocus />
    <x-input-error class="mt-2" :messages="$errors->get('name')" />
</div>
<div>
    <x-input-label for="description" :value="__('Description')" />
    <x-text-input id="description" name="description" type="text" class="mt-1 block w-full" :value="old('description', $feeType?->description ?? '')" />
    <x-input-error class="mt-2" :messages="$errors->get('description')" />
</div>
<div class="flex items-center gap-2">
    <input id="is_recurring" name="is_recurring" type="checkbox" value="1" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" @checked(old('is_recurring', $feeType?->is_recurring ?? false))>
    <x-input-label for="is_recurring" :value="__('Recurring fee')" class="mb-0" />
</div>
<div class="flex items-center gap-4">
    <x-primary-button>{{ __('Save') }}</x-primary-button>
    <a href="{{ route('admin.fee-types.index') }}" class="text-sm text-gray-600 hover:text-gray-900">{{ __('Cancel') }}</a>
</div>
