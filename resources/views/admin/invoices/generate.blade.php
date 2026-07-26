<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Generate Invoices') }}</h2></x-slot>
    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <p class="text-sm text-gray-600 mb-6">{{ __('Creates one invoice per active enrollment from fee structures for the selected class and session. Existing open invoices for the same session are skipped.') }}</p>
                <form method="POST" action="{{ route('admin.invoices.store') }}" class="space-y-6">
                    @csrf
                    <div>
                        <x-input-label for="academic_session_id" :value="__('Session')" />
                        <select id="academic_session_id" name="academic_session_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                            @foreach ($sessions as $session)
                                <option value="{{ $session->id }}" @selected(old('academic_session_id', \App\Models\AcademicSession::current()?->id) == $session->id)>{{ $session->name }}</option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('academic_session_id')" />
                    </div>
                    <div>
                        <x-input-label for="class_id" :value="__('Class')" />
                        <select id="class_id" name="class_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                            @foreach ($classes as $class)
                                <option value="{{ $class->id }}" @selected(old('class_id') == $class->id)>{{ $class->name }}</option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('class_id')" />
                    </div>
                    <div>
                        <x-input-label for="due_date" :value="__('Due Date')" />
                        <x-text-input id="due_date" name="due_date" type="date" class="mt-1 block w-full" :value="old('due_date')" />
                        <x-input-error class="mt-2" :messages="$errors->get('due_date')" />
                    </div>
                    <div class="flex items-center gap-4">
                        <x-primary-button>{{ __('Generate') }}</x-primary-button>
                        <a href="{{ route('admin.invoices.index') }}" class="text-sm text-gray-600 hover:text-gray-900">{{ __('Cancel') }}</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
