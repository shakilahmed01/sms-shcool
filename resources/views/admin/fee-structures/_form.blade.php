@csrf
@php $structure = $structure ?? null; @endphp
<div>
    <x-input-label for="academic_session_id" :value="__('Session')" />
    <select id="academic_session_id" name="academic_session_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
        @foreach ($sessions as $session)
            <option value="{{ $session->id }}" @selected(old('academic_session_id', $structure?->academic_session_id ?? \App\Models\AcademicSession::current()?->id) == $session->id)>{{ $session->name }}</option>
        @endforeach
    </select>
    <x-input-error class="mt-2" :messages="$errors->get('academic_session_id')" />
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <x-input-label for="class_id" :value="__('Class')" />
        <select id="class_id" name="class_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
            @foreach ($classes as $class)
                <option value="{{ $class->id }}" @selected(old('class_id', $structure?->class_id) == $class->id)>{{ $class->name }}</option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('class_id')" />
    </div>
    <div>
        <x-input-label for="fee_type_id" :value="__('Fee Type')" />
        <select id="fee_type_id" name="fee_type_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
            @foreach ($feeTypes as $feeType)
                <option value="{{ $feeType->id }}" @selected(old('fee_type_id', $structure?->fee_type_id) == $feeType->id)>{{ $feeType->name }}</option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('fee_type_id')" />
    </div>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <x-input-label for="amount" :value="__('Amount')" />
        <x-text-input id="amount" name="amount" type="number" step="0.01" min="0.01" class="mt-1 block w-full" :value="old('amount', $structure?->amount ?? '')" required />
        <x-input-error class="mt-2" :messages="$errors->get('amount')" />
    </div>
    <div>
        <x-input-label for="due_day" :value="__('Due Day (1–28)')" />
        <x-text-input id="due_day" name="due_day" type="number" min="1" max="28" class="mt-1 block w-full" :value="old('due_day', $structure?->due_day ?? '')" />
        <x-input-error class="mt-2" :messages="$errors->get('due_day')" />
    </div>
</div>
<div class="flex items-center gap-4">
    <x-primary-button>{{ __('Save') }}</x-primary-button>
    <a href="{{ route('admin.fee-structures.index') }}" class="text-sm text-gray-600 hover:text-gray-900">{{ __('Cancel') }}</a>
</div>
