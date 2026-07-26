<x-app-layout>
    <x-slot name="header">
        <x-page-header
            :title="__('Enrollments')"
            :breadcrumbs="[['label' => __('People')], ['label' => __('Enrollments')]]"
        >
            <x-slot name="actions">
                @can('students.create')
                    <a href="{{ route('admin.enrollments.create') }}" class="inline-flex items-center rounded-md bg-slate-800 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white hover:bg-slate-700">{{ __('New Enrollment') }}</a>
                @endcan
            </x-slot>
        </x-page-header>
    </x-slot>

    <div class="space-y-4 px-4 pb-8 sm:px-6 lg:px-8">
        <x-filter-bar :action="route('admin.enrollments.index')">
            <x-list-filters :filters="$filters" :sessions="$sessions" :classes="$classes" :sections="$sections" :show-section="true" :search-placeholder="__('Admission no or name')" />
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
            @if ($enrollments->hasPages())
                <x-slot name="footer">{{ $enrollments->links() }}</x-slot>
            @endif
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Student') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Session') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Class') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Section') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Roll') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Status') }}</th>
                        <th class="px-4 py-3 text-right text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($enrollments as $enrollment)
                        <tr class="hover:bg-slate-50/80">
                            <td class="px-4 py-3 text-sm font-medium text-slate-900 sm:px-6">{{ $enrollment->student->admission_no }} — {{ $enrollment->student->full_name }}</td>
                            <td class="px-4 py-3 text-sm text-slate-600 sm:px-6">
                                {{ $enrollment->academicSession->name }}
                                @if ($enrollment->academicSession->is_current)
                                    <x-status-badge status="success" :label="__('Current')" class="ms-1" />
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm text-slate-600 sm:px-6">{{ $enrollment->schoolClass->name }}</td>
                            <td class="px-4 py-3 text-sm text-slate-600 sm:px-6">{{ $enrollment->section->name }}</td>
                            <td class="px-4 py-3 text-sm text-slate-600 sm:px-6">{{ $enrollment->roll_no }}</td>
                            <td class="px-4 py-3 text-sm sm:px-6">
                                <x-status-badge :status="$enrollment->status === \App\Enums\EnrollmentStatus::Active ? 'success' : 'neutral'" :label="$enrollment->status->label()" />
                            </td>
                            <td class="space-x-3 whitespace-nowrap px-4 py-3 text-right text-sm sm:px-6">
                                @can('students.update')
                                    <a href="{{ route('admin.enrollments.edit', $enrollment) }}" class="sms-link font-medium">{{ __('Edit') }}</a>
                                @endcan
                                @can('students.delete')
                                    <x-confirm-form :action="route('admin.enrollments.destroy', $enrollment)" :confirm="__('Delete this enrollment?')">
                                        <button type="submit" class="font-medium text-red-600 hover:text-red-800">{{ __('Delete') }}</button>
                                    </x-confirm-form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <x-empty-state
                                    :title="__('No enrollments found')"
                                    :description="__('Create an enrollment or clear filters.')"
                                    :action-label="auth()->user()->can('students.create') ? __('New Enrollment') : null"
                                    :action-href="auth()->user()->can('students.create') ? route('admin.enrollments.create') : null"
                                />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </x-data-panel>
    </div>
</x-app-layout>
