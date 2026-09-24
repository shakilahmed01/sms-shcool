@props([
    'filters' => [],
    'sessions' => null,
    'classes' => null,
    'sections' => null,
    'showSearch' => true,
    'showSession' => true,
    'showClass' => true,
    'showSection' => false,
    'searchPlaceholder' => null,
])

@if ($showSearch)
    <div>
        <x-input-label for="q" :value="__('Search')" />
        <div class="relative mt-1">
            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
            </div>
            <x-text-input
                id="q"
                name="q"
                type="search"
                class="block w-full pl-9"
                :value="$filters['q'] ?? ''"
                :placeholder="$searchPlaceholder ?? __('Search…')"
            />
        </div>
    </div>
@endif

@if ($showSession && $sessions)
    <div>
        <x-input-label for="academic_session_id" :value="__('Session')" />
        <select id="academic_session_id" name="academic_session_id" class="sms-input">
            <option value="">{{ __('All sessions') }}</option>
            @foreach ($sessions as $session)
                <option value="{{ $session->id }}" @selected((int) ($filters['academic_session_id'] ?? 0) === $session->id)>
                    {{ $session->name }}
                </option>
            @endforeach
        </select>
    </div>
@endif

@if ($showClass && $classes)
    <div>
        <x-input-label for="class_id" :value="__('Class')" />
        <select id="class_id" name="class_id" class="sms-input">
            <option value="">{{ __('All classes') }}</option>
            @foreach ($classes as $class)
                <option value="{{ $class->id }}" @selected((int) ($filters['class_id'] ?? 0) === $class->id)>
                    {{ $class->name }}
                </option>
            @endforeach
        </select>
    </div>
@endif

@if ($showSection && $sections)
    <div>
        <x-input-label for="section_id" :value="__('Section')" />
        <select id="section_id" name="section_id" class="sms-input">
            <option value="">{{ __('All sections') }}</option>
            @foreach ($sections as $section)
                <option value="{{ $section->id }}" @selected((int) ($filters['section_id'] ?? 0) === $section->id)>
                    {{ $section->name }}
                </option>
            @endforeach
        </select>
    </div>
@endif

{{ $slot }}
