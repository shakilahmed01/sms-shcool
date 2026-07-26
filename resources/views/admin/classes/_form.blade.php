@csrf

<div>
    <x-input-label for="name" :value="__('Name')" />
    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $class->name ?? '')" required autofocus placeholder="Class 1" />
    <x-input-error class="mt-2" :messages="$errors->get('name')" />
</div>

<div>
    <x-input-label for="numeric_order" :value="__('Numeric Order')" />
    <x-text-input id="numeric_order" name="numeric_order" type="number" min="0" max="255" class="mt-1 block w-full" :value="old('numeric_order', $class->numeric_order ?? '')" required />
    <x-input-error class="mt-2" :messages="$errors->get('numeric_order')" />
</div>

<div class="flex items-center gap-4">
    <x-primary-button>{{ __('Save') }}</x-primary-button>
    <a href="{{ route('admin.classes.index') }}" class="text-sm text-gray-600 hover:text-gray-900">{{ __('Cancel') }}</a>
</div>
