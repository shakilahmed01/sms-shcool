@csrf

<div>
    <x-input-label for="name" :value="__('Name')" />
    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $subject->name ?? '')" required autofocus placeholder="Mathematics" />
    <x-input-error class="mt-2" :messages="$errors->get('name')" />
</div>

<div>
    <x-input-label for="code" :value="__('Code')" />
    <x-text-input id="code" name="code" type="text" class="mt-1 block w-full" :value="old('code', $subject->code ?? '')" required placeholder="MATH" />
    <x-input-error class="mt-2" :messages="$errors->get('code')" />
</div>

<div>
    <x-input-label for="type" :value="__('Type')" />
    <select id="type" name="type" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
        @foreach ($types as $type)
            <option value="{{ $type->value }}" @selected(old('type', $subject->type->value ?? 'theory') === $type->value)>{{ $type->label() }}</option>
        @endforeach
    </select>
    <x-input-error class="mt-2" :messages="$errors->get('type')" />
</div>

<div class="flex items-center gap-4">
    <x-primary-button>{{ __('Save') }}</x-primary-button>
    <a href="{{ route('admin.subjects.index') }}" class="text-sm text-gray-600 hover:text-gray-900">{{ __('Cancel') }}</a>
</div>
