<x-app-layout>
    <x-slot name="header">
        <x-page-header
            :title="__('Admissions')"
            :breadcrumbs="[['label' => __('Admissions')]]"
        >
            <x-slot name="actions">
                @can('admissions.create')
                    <a href="{{ route('admin.admissions.create') }}" class="inline-flex items-center rounded-md bg-slate-800 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white hover:bg-slate-700">{{ __('New Application') }}</a>
                @endcan
            </x-slot>
        </x-page-header>
    </x-slot>

    <div class="space-y-4 px-4 pb-8 sm:px-6 lg:px-8">
        <x-filter-bar :action="route('admin.admissions.index')">
            <x-list-filters :filters="$filters" :sessions="$sessions" :classes="$classes" :search-placeholder="__('Application no or name')" />
            <div>
                <x-input-label for="status" :value="__('Status')" />
                <select id="status" name="status" class="sms-input">
                    <option value="">{{ __('All statuses') }}</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>{{ $status->label() }}</option>
                    @endforeach
                </select>
            </div>
        </x-filter-bar>

        <x-data-panel>
            @if ($admissions->hasPages())
                <x-slot name="footer">{{ $admissions->links() }}</x-slot>
            @endif
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Application') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Applicant') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Session') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Class') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Status') }}</th>
                        <th class="px-4 py-3 text-right text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($admissions as $admission)
                        <tr class="hover:bg-slate-50/80">
                            <td class="px-4 py-3 text-sm font-medium text-slate-900 sm:px-6">{{ $admission->application_no }}</td>
                            <td class="px-4 py-3 text-sm text-slate-600 sm:px-6">{{ $admission->full_name }}</td>
                            <td class="px-4 py-3 text-sm text-slate-600 sm:px-6">{{ $admission->academicSession->name }}</td>
                            <td class="px-4 py-3 text-sm text-slate-600 sm:px-6">{{ $admission->appliedClass->name }}</td>
                            <td class="px-4 py-3 text-sm sm:px-6">
                                @php
                                    $tone = match ($admission->status) {
                                        \App\Enums\AdmissionStatus::Pending => 'warning',
                                        \App\Enums\AdmissionStatus::Approved => 'success',
                                        default => 'danger',
                                    };
                                @endphp
                                <x-status-badge :status="$tone" :label="$admission->status->label()" />
                            </td>
                            <td class="space-x-3 whitespace-nowrap px-4 py-3 text-right text-sm sm:px-6">
                                <a href="{{ route('admin.admissions.show', $admission) }}" class="sms-link font-medium">{{ __('View') }}</a>
                                @if ($admission->isPending())
                                    @can('admissions.update')
                                        <a href="{{ route('admin.admissions.edit', $admission) }}" class="sms-link font-medium">{{ __('Edit') }}</a>
                                    @endcan
                                    @can('admissions.approve')
                                        <a href="{{ route('admin.admissions.approve-form', $admission) }}" class="font-medium text-emerald-700 hover:text-emerald-900">{{ __('Review') }}</a>
                                    @endcan
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <x-empty-state
                                    :title="__('No admission applications found')"
                                    :action-label="auth()->user()->can('admissions.create') ? __('New Application') : null"
                                    :action-href="auth()->user()->can('admissions.create') ? route('admin.admissions.create') : null"
                                />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </x-data-panel>
    </div>
</x-app-layout>
