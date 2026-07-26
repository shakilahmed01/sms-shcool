<x-app-layout>
    <x-slot name="header">
        <x-page-header
            :title="__('Teachers')"
            :breadcrumbs="[['label' => __('People')], ['label' => __('Teachers')]]"
        >
            <x-slot name="actions">
                @can('teachers.create')
                    <a href="{{ route('admin.teachers.create') }}" class="inline-flex items-center rounded-md bg-slate-800 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white hover:bg-slate-700">{{ __('New Teacher') }}</a>
                @endcan
            </x-slot>
        </x-page-header>
    </x-slot>

    <div class="space-y-4 px-4 pb-8 sm:px-6 lg:px-8">
        <x-filter-bar :action="route('admin.teachers.index')">
            <x-list-filters :filters="$filters" :show-session="false" :show-class="false" :search-placeholder="__('Name, email, or employee no')" />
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
            @if ($teachers->hasPages())
                <x-slot name="footer">{{ $teachers->links() }}</x-slot>
            @endif
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Employee No') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Name') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Email') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Phone') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Status') }}</th>
                        <th class="px-4 py-3 text-right text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($teachers as $teacher)
                        <tr class="hover:bg-slate-50/80">
                            <td class="px-4 py-3 text-sm font-medium text-slate-900 sm:px-6">{{ $teacher->employee_no }}</td>
                            <td class="px-4 py-3 text-sm text-slate-900 sm:px-6">{{ $teacher->user->name }}</td>
                            <td class="px-4 py-3 text-sm text-slate-600 sm:px-6">{{ $teacher->user->email }}</td>
                            <td class="px-4 py-3 text-sm text-slate-600 sm:px-6">{{ $teacher->phone ?: '—' }}</td>
                            <td class="px-4 py-3 text-sm sm:px-6">
                                <x-status-badge :status="$teacher->status === \App\Enums\TeacherStatus::Active ? 'success' : 'neutral'" :label="$teacher->status->label()" />
                            </td>
                            <td class="space-x-3 whitespace-nowrap px-4 py-3 text-right text-sm sm:px-6">
                                @can('teachers.update')
                                    <a href="{{ route('admin.teachers.edit', $teacher) }}" class="sms-link font-medium">{{ __('Edit') }}</a>
                                @endcan
                                @can('teachers.delete')
                                    <x-confirm-form :action="route('admin.teachers.destroy', $teacher)" :confirm="__('Delete this teacher?')">
                                        <button type="submit" class="font-medium text-red-600 hover:text-red-800">{{ __('Delete') }}</button>
                                    </x-confirm-form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <x-empty-state
                                    :title="__('No teachers found')"
                                    :action-label="auth()->user()->can('teachers.create') ? __('New Teacher') : null"
                                    :action-href="auth()->user()->can('teachers.create') ? route('admin.teachers.create') : null"
                                />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </x-data-panel>
    </div>
</x-app-layout>
