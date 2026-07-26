<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Admissions') }}</h2>
            @can('admissions.create')
                <a href="{{ route('admin.admissions.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                    {{ __('New Application') }}
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <x-flash />

            <div class="mb-4 flex flex-wrap gap-2">
                <a href="{{ route('admin.admissions.index') }}"
                    class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $currentStatus === null ? 'bg-gray-800 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    {{ __('All') }}
                </a>
                @foreach ($statuses as $status)
                    <a href="{{ route('admin.admissions.index', ['status' => $status->value]) }}"
                        class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $currentStatus === $status->value ? 'bg-gray-800 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                        {{ $status->label() }}
                    </a>
                @endforeach
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Application') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Applicant') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Session') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Class') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Status') }}</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($admissions as $admission)
                            <tr>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $admission->application_no }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $admission->full_name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $admission->academicSession->name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $admission->appliedClass->name }}</td>
                                <td class="px-6 py-4 text-sm">
                                    @if ($admission->status === \App\Enums\AdmissionStatus::Pending)
                                        <span class="inline-flex rounded-full bg-yellow-100 px-2 py-1 text-xs font-semibold text-yellow-800">{{ $admission->status->label() }}</span>
                                    @elseif ($admission->status === \App\Enums\AdmissionStatus::Approved)
                                        <span class="inline-flex rounded-full bg-green-100 px-2 py-1 text-xs font-semibold text-green-800">{{ $admission->status->label() }}</span>
                                    @else
                                        <span class="inline-flex rounded-full bg-red-100 px-2 py-1 text-xs font-semibold text-red-800">{{ $admission->status->label() }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-right space-x-2 whitespace-nowrap">
                                    <a href="{{ route('admin.admissions.show', $admission) }}" class="text-indigo-600 hover:text-indigo-900">{{ __('View') }}</a>
                                    @if ($admission->isPending())
                                        @can('admissions.update')
                                            <a href="{{ route('admin.admissions.edit', $admission) }}" class="text-indigo-600 hover:text-indigo-900">{{ __('Edit') }}</a>
                                        @endcan
                                        @can('admissions.approve')
                                            <a href="{{ route('admin.admissions.approve-form', $admission) }}" class="text-green-600 hover:text-green-900">{{ __('Review') }}</a>
                                        @endcan
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-6 py-8 text-center text-sm text-gray-500">{{ __('No admission applications yet.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
