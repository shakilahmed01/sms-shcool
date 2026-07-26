@csrf

<div>
    <x-input-label for="academic_session_id" :value="__('Academic Session')" />
    <select id="academic_session_id" name="academic_session_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
        @foreach ($sessions as $session)
            <option value="{{ $session->id }}" @selected(old('academic_session_id', $exam->academic_session_id ?? \App\Models\AcademicSession::current()?->id) == $session->id)>
                {{ $session->name }}@if ($session->is_current) ({{ __('Current') }})@endif
            </option>
        @endforeach
    </select>
    <x-input-error class="mt-2" :messages="$errors->get('academic_session_id')" />
</div>

<div>
    <x-input-label for="name" :value="__('Name')" />
    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $exam->name ?? '')" required autofocus placeholder="Midterm Exam" />
    <x-input-error class="mt-2" :messages="$errors->get('name')" />
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <x-input-label for="start_date" :value="__('Start Date')" />
        <x-text-input id="start_date" name="start_date" type="date" class="mt-1 block w-full" :value="old('start_date', isset($exam) ? $exam->start_date->format('Y-m-d') : '')" required />
        <x-input-error class="mt-2" :messages="$errors->get('start_date')" />
    </div>
    <div>
        <x-input-label for="end_date" :value="__('End Date')" />
        <x-text-input id="end_date" name="end_date" type="date" class="mt-1 block w-full" :value="old('end_date', isset($exam) ? $exam->end_date->format('Y-m-d') : '')" required />
        <x-input-error class="mt-2" :messages="$errors->get('end_date')" />
    </div>
</div>

<div class="flex items-center gap-4">
    <x-primary-button>{{ __('Save') }}</x-primary-button>
    <a href="{{ isset($exam) ? route('admin.exams.show', $exam) : route('admin.exams.index') }}" class="text-sm text-gray-600 hover:text-gray-900">{{ __('Cancel') }}</a>
</div>
