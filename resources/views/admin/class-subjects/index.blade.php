<x-app-layout>
    <x-slot name="header">
        <x-page-header :title="__('Class Subjects')" :breadcrumbs="[['label' => __('Academic')], ['label' => __('Class Subjects')]]">
            <x-slot name="actions">
                @can('academic.create')
                    <a href="{{ route('admin.class-subjects.create') }}" class="inline-flex items-center rounded-md bg-slate-800 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white hover:bg-slate-700">{{ __('Assign Subject') }}</a>
                @endcan
            </x-slot>
        </x-page-header>
    </x-slot>
    <div class="space-y-4 px-4 pb-8 sm:px-6 lg:px-8">
        <x-filter-bar :action="route('admin.class-subjects.index')">
            <x-list-filters :filters="$filters" :sessions="$sessions" :classes="$classes" :show-search="false" />
            <div>
                <x-input-label for="subject_id" :value="__('Subject')" />
                <select id="subject_id" name="subject_id" class="sms-input">
                    <option value="">{{ __('All subjects') }}</option>
                    @foreach ($subjects as $subject)
                        <option value="{{ $subject->id }}" @selected((int) ($filters['subject_id'] ?? 0) === $subject->id)>{{ $subject->name }}</option>
                    @endforeach
                </select>
            </div>
        </x-filter-bar>
        <x-data-panel>
            @if ($classSubjects->hasPages())
                <x-slot name="footer">{{ $classSubjects->links() }}</x-slot>
            @endif
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Session') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Class') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Subject') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Full') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Pass') }}</th>
                        <th class="px-4 py-3 text-right text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($classSubjects as $classSubject)
                        <tr class="hover:bg-slate-50/80">
                            <td class="px-4 py-3 text-sm text-slate-600 sm:px-6">{{ $classSubject->academicSession->name }}</td>
                            <td class="px-4 py-3 text-sm font-medium text-slate-900 sm:px-6">{{ $classSubject->schoolClass->name }}</td>
                            <td class="px-4 py-3 text-sm text-slate-600 sm:px-6">{{ $classSubject->subject->name }} ({{ $classSubject->subject->code }})</td>
                            <td class="px-4 py-3 text-sm text-slate-600 sm:px-6">{{ $classSubject->full_marks }}</td>
                            <td class="px-4 py-3 text-sm text-slate-600 sm:px-6">{{ $classSubject->pass_marks }}</td>
                            <td class="space-x-3 whitespace-nowrap px-4 py-3 text-right text-sm sm:px-6">
                                @can('academic.update')
                                    <a href="{{ route('admin.class-subjects.edit', $classSubject) }}" class="sms-link font-medium">{{ __('Edit') }}</a>
                                @endcan
                                @can('academic.delete')
                                    <x-confirm-form :action="route('admin.class-subjects.destroy', $classSubject)" :confirm="__('Delete this class subject?')">
                                        <button type="submit" class="font-medium text-red-600 hover:text-red-800">{{ __('Delete') }}</button>
                                    </x-confirm-form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><x-empty-state :title="__('No class subjects found')" /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </x-data-panel>
    </div>
</x-app-layout>
