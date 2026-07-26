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
        <x-text-input
            id="q"
            name="q"
            type="search"
            class="mt-1 block w-full"
            :value="$filters['q'] ?? ''"
            :placeholder="$searchPlaceholder ?? __('Search…')"
        />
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
