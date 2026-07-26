@csrf

@php
    $linkedStudentIds = collect(old('student_ids', isset($parent) ? $parent->students->pluck('id')->all() : []))
        ->map(fn ($id) => (int) $id)
        ->all();

    $linkedRelations = old(
        'relations',
        isset($parent)
            ? $parent->students->mapWithKeys(fn ($student) => [
                (string) $student->id => $student->pivot->relation->value,
            ])->all()
            : []
    );
@endphp

<div>
    <x-input-label for="name" :value="__('Name')" />
    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $parent->user->name ?? '')" required autofocus />
    <x-input-error class="mt-2" :messages="$errors->get('name')" />
</div>

<div>
    <x-input-label for="email" :value="__('Email')" />
    <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $parent->user->email ?? '')" required />
    <x-input-error class="mt-2" :messages="$errors->get('email')" />
</div>

<div>
    <x-input-label for="password" :value="__('Password')" />
    <x-text-input id="password" name="password" type="password" class="mt-1 block w-full" autocomplete="new-password" />
    <p class="mt-1 text-xs text-gray-500">
        @isset($parent)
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
    <x-input-label for="phone" :value="__('Phone')" />
    <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" :value="old('phone', $parent->phone ?? '')" />
    <x-input-error class="mt-2" :messages="$errors->get('phone')" />
</div>

<div>
    <x-input-label for="occupation" :value="__('Occupation')" />
    <x-text-input id="occupation" name="occupation" type="text" class="mt-1 block w-full" :value="old('occupation', $parent->occupation ?? '')" />
    <x-input-error class="mt-2" :messages="$errors->get('occupation')" />
</div>

<div>
    <x-input-label for="address" :value="__('Address')" />
    <textarea id="address" name="address" rows="3" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('address', $parent->address ?? '') }}</textarea>
    <x-input-error class="mt-2" :messages="$errors->get('address')" />
</div>

<div class="border-t border-gray-200 pt-6 space-y-4" x-data="{ selected: @js($linkedStudentIds) }">
    <div>
        <h3 class="text-sm font-medium text-gray-900">{{ __('Linked students') }}</h3>
        <p class="mt-1 text-xs text-gray-500">{{ __('Select one or more students and choose a relation for each. The default relation applies when a student-specific relation is not set.') }}</p>
    </div>

    <div>
        <x-input-label for="relation" :value="__('Default relation')" />
        <select id="relation" name="relation" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
            @foreach ($relations as $relation)
                <option value="{{ $relation->value }}" @selected(old('relation', \App\Enums\ParentRelation::Guardian->value) === $relation->value)>
                    {{ $relation->label() }}
                </option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('relation')" />
    </div>

    @if ($students->isEmpty())
        <p class="text-sm text-gray-500">{{ __('No students available to link. Create students first.') }}</p>
    @else
        <div class="space-y-3 max-h-80 overflow-y-auto border border-gray-200 rounded-md p-3">
            @foreach ($students as $student)
                <div class="rounded-md border border-gray-100 p-3">
                    <label class="inline-flex items-center gap-2">
                        <input
                            type="checkbox"
                            name="student_ids[]"
                            value="{{ $student->id }}"
                            class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                            x-model.number="selected"
                        >
                        <span class="text-sm text-gray-800">
                            {{ $student->admission_no }} — {{ $student->full_name }}
                        </span>
                    </label>

                    <div class="mt-2 ms-6" x-show="selected.includes({{ $student->id }})" style="display: none;">
                        <x-input-label :for="'relation_'.$student->id" :value="__('Relation')" />
                        <select
                            id="relation_{{ $student->id }}"
                            name="relations[{{ $student->id }}]"
                            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                        >
                            @foreach ($relations as $relation)
                                <option
                                    value="{{ $relation->value }}"
                                    @selected(($linkedRelations[(string) $student->id] ?? $linkedRelations[$student->id] ?? old('relation', \App\Enums\ParentRelation::Guardian->value)) === $relation->value)
                                >
                                    {{ $relation->label() }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <x-input-error class="mt-2" :messages="$errors->get('student_ids')" />
    <x-input-error class="mt-2" :messages="$errors->get('relations')" />
</div>

<div class="flex items-center gap-4">
    <x-primary-button>{{ __('Save') }}</x-primary-button>
    <a href="{{ route('admin.parents.index') }}" class="text-sm text-gray-600 hover:text-gray-900">{{ __('Cancel') }}</a>
</div>
