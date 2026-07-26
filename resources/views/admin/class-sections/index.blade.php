<x-app-layout>
    <x-slot name="header">
        <x-page-header :title="__('Class Sections')" :breadcrumbs="[['label' => __('Academic')], ['label' => __('Class Sections')]]">
            <x-slot name="actions">
                @can('academic.create')
                    <a href="{{ route('admin.class-sections.create') }}" class="inline-flex items-center rounded-md bg-slate-800 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white hover:bg-slate-700">{{ __('Assign Section') }}</a>
                @endcan
            </x-slot>
        </x-page-header>
    </x-slot>
    <div class="space-y-4 px-4 pb-8 sm:px-6 lg:px-8">
        <x-filter-bar :action="route('admin.class-sections.index')">
            <x-list-filters :filters="$filters" :sessions="$sessions" :classes="$classes" :sections="$sections" :show-search="false" :show-section="true" />
        </x-filter-bar>
        <x-data-panel>
            @if ($classSections->hasPages())
                <x-slot name="footer">{{ $classSections->links() }}</x-slot>
            @endif
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Session') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Class') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Section') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Capacity') }}</th>
                        <th class="px-4 py-3 text-right text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($classSections as $classSection)
                        <tr class="hover:bg-slate-50/80">
                            <td class="px-4 py-3 text-sm text-slate-600 sm:px-6">
                                {{ $classSection->academicSession->name }}
                                @if ($classSection->academicSession->is_current)
                                    <x-status-badge status="success" :label="__('Current')" class="ms-1" />
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm font-medium text-slate-900 sm:px-6">{{ $classSection->schoolClass->name }}</td>
                            <td class="px-4 py-3 text-sm text-slate-600 sm:px-6">{{ $classSection->section->name }}</td>
                            <td class="px-4 py-3 text-sm text-slate-600 sm:px-6">{{ $classSection->capacity ?? '—' }}</td>
                            <td class="space-x-3 whitespace-nowrap px-4 py-3 text-right text-sm sm:px-6">
                                @can('academic.update')
                                    <a href="{{ route('admin.class-sections.edit', $classSection) }}" class="sms-link font-medium">{{ __('Edit') }}</a>
                                @endcan
                                @can('academic.delete')
                                    <x-confirm-form :action="route('admin.class-sections.destroy', $classSection)" :confirm="__('Delete this class section?')">
                                        <button type="submit" class="font-medium text-red-600 hover:text-red-800">{{ __('Delete') }}</button>
                                    </x-confirm-form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5"><x-empty-state :title="__('No class sections found')" /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </x-data-panel>
    </div>
</x-app-layout>
