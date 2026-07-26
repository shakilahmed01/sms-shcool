<x-app-layout>
    <x-slot name="header">
        <x-page-header
            :title="__('Students')"
            :breadcrumbs="[['label' => __('People')], ['label' => __('Students')]]"
        >
            <x-slot name="actions">
                @can('students.create')
                    <a href="{{ route('admin.students.create') }}" class="inline-flex items-center rounded-md bg-slate-800 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white hover:bg-slate-700">{{ __('Add Student') }}</a>
                @endcan
            </x-slot>
        </x-page-header>
    </x-slot>

    <div class="space-y-4 px-4 pb-8 sm:px-6 lg:px-8">
        <x-filter-bar :action="route('admin.students.index')">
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
            @if ($students->hasPages())
                <x-slot name="footer">{{ $students->links() }}</x-slot>
            @endif
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500 sm:px-6">{{ __('Admission No') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500 sm:px-6">{{ __('Name') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500 sm:px-6">{{ __('Class / Section') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500 sm:px-6">{{ __('Roll') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500 sm:px-6">{{ __('Status') }}</th>
                        <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-slate-500 sm:px-6">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @forelse ($students as $student)
                        @php $enrollment = $student->enrollments->first(); @endphp
                        <tr class="hover:bg-slate-50/80">
                            <td class="whitespace-nowrap px-4 py-3 text-sm font-medium text-slate-900 sm:px-6">
                                <div class="flex items-center gap-3">
                                    @if ($student->photo)
                                        <img src="{{ Storage::url($student->photo) }}" alt="" class="h-8 w-8 rounded-full object-cover">
                                    @else
                                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-slate-200 text-xs font-semibold text-slate-600">{{ strtoupper(substr($student->first_name, 0, 1).substr($student->last_name, 0, 1)) }}</span>
                                    @endif
                                    {{ $student->admission_no }}
                                </div>
                            </td>
                            <td class="px-4 py-3 text-sm text-slate-900 sm:px-6">{{ $student->full_name }}</td>
                            <td class="px-4 py-3 text-sm text-slate-600 sm:px-6">{{ $enrollment ? $enrollment->schoolClass->name.'-'.$enrollment->section->name : '—' }}</td>
                            <td class="px-4 py-3 text-sm text-slate-600 sm:px-6">{{ $enrollment?->roll_no ?? '—' }}</td>
                            <td class="px-4 py-3 text-sm sm:px-6">
                                <x-status-badge :status="$student->status === \App\Enums\StudentStatus::Active ? 'success' : 'neutral'" :label="$student->status->label()" />
                            </td>
                            <td class="space-x-3 whitespace-nowrap px-4 py-3 text-right text-sm sm:px-6">
                                @can('students.update')
                                    <a href="{{ route('admin.students.edit', $student) }}" class="sms-link font-medium">{{ __('Edit') }}</a>
                                @endcan
                                @can('students.delete')
                                    <x-confirm-form :action="route('admin.students.destroy', $student)" :confirm="__('Delete this student?')">
                                        <button type="submit" class="font-medium text-red-600 hover:text-red-800">{{ __('Delete') }}</button>
                                    </x-confirm-form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <x-empty-state
                                    :title="__('No students yet')"
                                    :description="__('Add a student, or clear filters if you expected results.')"
                                    :action-label="auth()->user()->can('students.create') ? __('Add Student') : null"
                                    :action-href="auth()->user()->can('students.create') ? route('admin.students.create') : null"
                                />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </x-data-panel>
    </div>
</x-app-layout>
