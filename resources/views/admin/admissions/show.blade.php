<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Application') }} — {{ $admission->application_no }}
            </h2>
            <div class="flex items-center gap-3">
                @if ($admission->isPending())
                    @can('admissions.update')
                        <a href="{{ route('admin.admissions.edit', $admission) }}" class="text-sm text-indigo-600 hover:text-indigo-900">{{ __('Edit') }}</a>
                    @endcan
                    @can('admissions.approve')
                        <a href="{{ route('admin.admissions.approve-form', $admission) }}" class="inline-flex items-center px-4 py-2 bg-gray-800 rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                            {{ __('Review') }}
                        </a>
                    @endcan
                @endif
                <a href="{{ route('admin.admissions.index') }}" class="text-sm text-gray-600 hover:text-gray-900">{{ __('Back') }}</a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash />

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg space-y-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-medium text-gray-900">{{ $admission->full_name }}</h3>
                        <p class="mt-1 text-sm text-gray-600">{{ $admission->application_no }}</p>
                    </div>
                    @if ($admission->status === \App\Enums\AdmissionStatus::Pending)
                        <span class="inline-flex rounded-full bg-yellow-100 px-3 py-1 text-xs font-semibold text-yellow-800">{{ $admission->status->label() }}</span>
                    @elseif ($admission->status === \App\Enums\AdmissionStatus::Approved)
                        <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-800">{{ $admission->status->label() }}</span>
                    @else
                        <span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-800">{{ $admission->status->label() }}</span>
                    @endif
                </div>

                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <dt class="text-gray-500">{{ __('Date of Birth') }}</dt>
                        <dd class="mt-1 text-gray-900">{{ $admission->dob?->format('d M Y') ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">{{ __('Gender') }}</dt>
                        <dd class="mt-1 text-gray-900">{{ $admission->gender?->label() ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">{{ __('Blood Group') }}</dt>
                        <dd class="mt-1 text-gray-900">{{ $admission->blood_group ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">{{ __('Academic Session') }}</dt>
                        <dd class="mt-1 text-gray-900">{{ $admission->academicSession->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">{{ __('Applied Class') }}</dt>
                        <dd class="mt-1 text-gray-900">{{ $admission->appliedClass->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">{{ __('Address') }}</dt>
                        <dd class="mt-1 text-gray-900">{{ $admission->address ?? '—' }}</dd>
                    </div>
                </dl>

                @if ($admission->notes)
                    <div>
                        <h4 class="text-sm font-medium text-gray-900">{{ __('Notes') }}</h4>
                        <p class="mt-1 text-sm text-gray-600 whitespace-pre-line">{{ $admission->notes }}</p>
                    </div>
                @endif

                @if ($admission->reviewed_at)
                    <div class="border-t border-gray-200 pt-4 text-sm text-gray-600">
                        {{ __('Reviewed by') }}
                        <span class="font-medium text-gray-900">{{ $admission->reviewer?->name ?? __('Unknown') }}</span>
                        {{ __('on') }} {{ $admission->reviewed_at->format('d M Y H:i') }}
                    </div>
                @endif

                @if ($admission->student)
                    <div class="rounded-md bg-green-50 border border-green-100 p-4 text-sm text-green-800">
                        {{ __('Student created:') }}
                        <a href="{{ route('admin.students.edit', $admission->student) }}" class="font-semibold underline">
                            {{ $admission->student->admission_no }} — {{ $admission->student->full_name }}
                        </a>
                    </div>
                @endif

                @if ($admission->isPending())
                    @can('admissions.delete')
                        <form method="POST" action="{{ route('admin.admissions.destroy', $admission) }}" onsubmit="return confirm('Delete this pending application?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-sm text-red-600 hover:text-red-900">{{ __('Delete application') }}</button>
                        </form>
                    @endcan
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
