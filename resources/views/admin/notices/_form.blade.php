@csrf
@php
    $notice = $notice ?? null;
    $selectedRoles = old('roles', $notice?->recipients->pluck('role')->filter()->values()->all() ?? []);
    $selectedClasses = old('class_ids', $notice?->recipients->pluck('class_id')->filter()->values()->all() ?? []);
    $audience = old('audience', $notice?->audience->value ?? 'all');
@endphp

<div>
    <x-input-label for="title" :value="__('Title')" />
    <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title', $notice?->title ?? '')" required autofocus />
    <x-input-error class="mt-2" :messages="$errors->get('title')" />
</div>

<div>
    <x-input-label for="body" :value="__('Body')" />
    <textarea id="body" name="body" rows="6" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>{{ old('body', $notice?->body ?? '') }}</textarea>
    <x-input-error class="mt-2" :messages="$errors->get('body')" />
</div>

<div>
    <x-input-label for="audience" :value="__('Audience')" />
    <select id="audience" name="audience" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required
        onchange="document.getElementById('roles-box').classList.toggle('hidden', this.value !== 'role'); document.getElementById('classes-box').classList.toggle('hidden', this.value !== 'class');">
        @foreach ($audiences as $item)
            <option value="{{ $item->value }}" @selected($audience === $item->value)>{{ $item->label() }}</option>
        @endforeach
    </select>
    <x-input-error class="mt-2" :messages="$errors->get('audience')" />
</div>

<div id="roles-box" class="{{ $audience === 'role' ? '' : 'hidden' }}">
    <x-input-label :value="__('Roles')" />
    <div class="mt-2 grid grid-cols-2 gap-2">
        @foreach ($roles as $role)
            <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                <input type="checkbox" name="roles[]" value="{{ $role }}" class="rounded border-gray-300 text-indigo-600 shadow-sm" @checked(in_array($role, $selectedRoles, true))>
                {{ ucfirst($role) }}
            </label>
        @endforeach
    </div>
    <x-input-error class="mt-2" :messages="$errors->get('roles')" />
</div>

<div id="classes-box" class="{{ $audience === 'class' ? '' : 'hidden' }}">
    <x-input-label :value="__('Classes')" />
    <div class="mt-2 grid grid-cols-2 sm:grid-cols-3 gap-2">
        @foreach ($classes as $class)
            <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                <input type="checkbox" name="class_ids[]" value="{{ $class->id }}" class="rounded border-gray-300 text-indigo-600 shadow-sm" @checked(in_array($class->id, $selectedClasses, true))>
                {{ $class->name }}
            </label>
        @endforeach
    </div>
    <x-input-error class="mt-2" :messages="$errors->get('class_ids')" />
</div>

<div>
    <x-input-label for="published_at" :value="__('Publish At')" />
    <x-text-input id="published_at" name="published_at" type="datetime-local" class="mt-1 block w-full" :value="old('published_at', $notice?->published_at?->format('Y-m-d\\TH:i'))" />
    <div class="mt-2">
        <label class="inline-flex items-center gap-2 text-sm text-gray-700">
            <input type="checkbox" name="publish_now" value="1" class="rounded border-gray-300 text-indigo-600 shadow-sm" @checked(old('publish_now', ! $notice || $notice->isPublished()))>
            {{ __('Publish immediately') }}
        </label>
    </div>
    <x-input-error class="mt-2" :messages="$errors->get('published_at')" />
</div>

<div class="flex items-center gap-4">
    <x-primary-button>{{ __('Save') }}</x-primary-button>
    <a href="{{ route('admin.notices.index') }}" class="text-sm text-gray-600 hover:text-gray-900">{{ __('Cancel') }}</a>
</div>
