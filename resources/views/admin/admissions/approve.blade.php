<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Review Application') }} — {{ $admission->application_no }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg space-y-4">
                <div>
                    <h3 class="text-lg font-medium text-gray-900">{{ $admission->full_name }}</h3>
                    <p class="mt-1 text-sm text-gray-600">
                        {{ $admission->academicSession->name }} · {{ $admission->appliedClass->name }}
                    </p>
                </div>

                <div class="rounded-md bg-blue-50 border border-blue-100 p-4 text-sm text-blue-800">
                    {{ __('Approving creates a student record, generates an admission number, and enrolls the student in the applied class for this session. Choose a valid section and unique roll number.') }}
                </div>

                <form method="POST" action="{{ route('admin.admissions.approve', $admission) }}" class="space-y-6">
                    @csrf

                    <div>
                        <x-input-label for="section_id" :value="__('Section')" />
                        <select id="section_id" name="section_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                            <option value="">{{ __('— Select section —') }}</option>
                            @foreach ($sections as $section)
                                <option value="{{ $section->id }}" @selected((int) old('section_id') === $section->id)>{{ $section->name }}</option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('section_id')" />
                    </div>

                    <div>
                        <x-input-label for="roll_no" :value="__('Roll No')" />
                        <x-text-input id="roll_no" name="roll_no" type="text" class="mt-1 block w-full" :value="old('roll_no')" required />
                        <x-input-error class="mt-2" :messages="$errors->get('roll_no')" />
                    </div>

                    <div>
                        <x-input-label for="notes" :value="__('Review Notes')" />
                        <textarea id="notes" name="notes" rows="3" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('notes', $admission->notes) }}</textarea>
                        <x-input-error class="mt-2" :messages="$errors->get('notes')" />
                    </div>

                    <div class="flex items-center gap-4">
                        <x-primary-button>{{ __('Approve & Enroll') }}</x-primary-button>
                        <a href="{{ route('admin.admissions.show', $admission) }}" class="text-sm text-gray-600 hover:text-gray-900">{{ __('Cancel') }}</a>
                    </div>
                </form>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <h3 class="text-lg font-medium text-gray-900">{{ __('Reject application') }}</h3>
                <p class="mt-1 text-sm text-gray-600">{{ __('Rejection does not create a student or enrollment.') }}</p>

                <form method="POST" action="{{ route('admin.admissions.reject', $admission) }}" class="mt-6 space-y-6">
                    @csrf

                    <div>
                        <x-input-label for="reject_notes" :value="__('Rejection Notes')" />
                        <textarea id="reject_notes" name="notes" rows="3" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('notes', $admission->notes) }}</textarea>
                        <x-input-error class="mt-2" :messages="$errors->get('notes')" />
                    </div>

                    <x-danger-button onclick="return confirm('Reject this application?');">
                        {{ __('Reject') }}
                    </x-danger-button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
