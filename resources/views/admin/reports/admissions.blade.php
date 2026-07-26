<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Admission Register') }}</h2>
            <a href="{{ route('admin.reports.index') }}" class="text-sm text-gray-600 hover:text-gray-900">{{ __('All Reports') }}</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <form method="GET" action="{{ route('admin.reports.admissions') }}" class="bg-white shadow sm:rounded-lg p-4 grid grid-cols-1 sm:grid-cols-4 gap-4">
                <div>
                    <x-input-label for="academic_session_id" :value="__('Session')" />
                    <select id="academic_session_id" name="academic_session_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="">{{ __('All sessions') }}</option>
                        @foreach ($sessions as $session)
                            <option value="{{ $session->id }}" @selected((int) ($filters['academic_session_id'] ?? 0) === $session->id)>{{ $session->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="class_id" :value="__('Applied Class')" />
                    <select id="class_id" name="class_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="">{{ __('All classes') }}</option>
                        @foreach ($classes as $class)
                            <option value="{{ $class->id }}" @selected((int) ($filters['class_id'] ?? 0) === $class->id)>{{ $class->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="status" :value="__('Status')" />
                    <select id="status" name="status" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="">{{ __('All statuses') }}</option>
                        @foreach ($statuses as $status)
                            <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>{{ $status->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-end">
                    <x-primary-button>{{ __('Filter') }}</x-primary-button>
                </div>
            </form>

            @include('admin.reports._export-buttons', ['ready' => true])

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Application') }}</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Name') }}</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Class') }}</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Session') }}</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Status') }}</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Reviewed') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($report['rows'] as $row)
                            <tr>
                                <td class="px-4 py-3 text-sm text-gray-600">{{ $row->application_no }}</td>
                                <td class="px-4 py-3 text-sm text-gray-900">{{ $row->full_name }}</td>
                                <td class="px-4 py-3 text-sm text-gray-600">{{ $row->appliedClass?->name }}</td>
                                <td class="px-4 py-3 text-sm text-gray-600">{{ $row->academicSession?->name }}</td>
                                <td class="px-4 py-3 text-sm text-gray-600">{{ $row->status->label() }}</td>
                                <td class="px-4 py-3 text-sm text-gray-600">{{ $row->reviewed_at?->format('Y-m-d') ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-8 text-center text-sm text-gray-500">{{ __('No admissions found.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
