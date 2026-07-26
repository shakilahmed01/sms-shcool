@csrf

@php $grade = $grade ?? null; @endphp

<div>
    <x-input-label for="name" :value="__('Name')" />
    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $grade?->name ?? '')" required autofocus placeholder="A+" />
    <x-input-error class="mt-2" :messages="$errors->get('name')" />
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <x-input-label for="min_mark" :value="__('Min %')" />
        <x-text-input id="min_mark" name="min_mark" type="number" step="0.01" min="0" max="100" class="mt-1 block w-full" :value="old('min_mark', $grade?->min_mark ?? '')" required />
        <x-input-error class="mt-2" :messages="$errors->get('min_mark')" />
    </div>
    <div>
        <x-input-label for="max_mark" :value="__('Max %')" />
        <x-text-input id="max_mark" name="max_mark" type="number" step="0.01" min="0" max="100" class="mt-1 block w-full" :value="old('max_mark', $grade?->max_mark ?? '')" required />
        <x-input-error class="mt-2" :messages="$errors->get('max_mark')" />
    </div>
</div>

<div>
    <x-input-label for="remark" :value="__('Remark')" />
    <x-text-input id="remark" name="remark" type="text" class="mt-1 block w-full" :value="old('remark', $grade?->remark ?? '')" placeholder="Excellent" />
    <x-input-error class="mt-2" :messages="$errors->get('remark')" />
</div>

<div>
    <x-input-label for="sort_order" :value="__('Sort Order')" />
    <x-text-input id="sort_order" name="sort_order" type="number" min="0" max="255" class="mt-1 block w-full" :value="old('sort_order', $grade?->sort_order ?? 1)" required />
    <x-input-error class="mt-2" :messages="$errors->get('sort_order')" />
</div>

<div class="flex items-center gap-4">
    <x-primary-button>{{ __('Save') }}</x-primary-button>
    <a href="{{ route('admin.grades.index') }}" class="text-sm text-gray-600 hover:text-gray-900">{{ __('Cancel') }}</a>
</div>
