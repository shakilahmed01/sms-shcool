<x-app-layout>
    <x-slot name="header">
        <x-page-header
            :title="__('Parents')"
            :breadcrumbs="[['label' => __('People')], ['label' => __('Parents')]]"
        >
            <x-slot name="actions">
                @can('parents.create')
                    <a href="{{ route('admin.parents.create') }}" class="inline-flex items-center rounded-md bg-slate-800 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white hover:bg-slate-700">{{ __('New Parent') }}</a>
                @endcan
            </x-slot>
        </x-page-header>
    </x-slot>

    <div class="space-y-4 px-4 pb-8 sm:px-6 lg:px-8">
        <x-filter-bar :action="route('admin.parents.index')">
            <x-list-filters :filters="$filters" :show-session="false" :show-class="false" :search-placeholder="__('Name, phone, email, or student')" />
        </x-filter-bar>

        <x-data-panel>
            @if ($parents->hasPages())
                <x-slot name="footer">{{ $parents->links() }}</x-slot>
            @endif
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Name') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Email') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Phone') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Linked Students') }}</th>
                        <th class="px-4 py-3 text-right text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($parents as $parent)
                        <tr class="hover:bg-slate-50/80">
                            <td class="px-4 py-3 text-sm font-medium text-slate-900 sm:px-6">{{ $parent->user->name }}</td>
                            <td class="px-4 py-3 text-sm text-slate-600 sm:px-6">{{ $parent->user->email }}</td>
                            <td class="px-4 py-3 text-sm text-slate-600 sm:px-6">{{ $parent->phone ?: '—' }}</td>
                            <td class="px-4 py-3 text-sm text-slate-600 sm:px-6">
                                @forelse ($parent->students as $student)
                                    <div>{{ $student->admission_no }} — {{ $student->full_name }}</div>
                                @empty
                                    —
                                @endforelse
                            </td>
                            <td class="space-x-3 whitespace-nowrap px-4 py-3 text-right text-sm sm:px-6">
                                @can('parents.update')
                                    <a href="{{ route('admin.parents.edit', $parent) }}" class="sms-link font-medium">{{ __('Edit') }}</a>
                                @endcan
                                @can('parents.delete')
                                    <x-confirm-form :action="route('admin.parents.destroy', $parent)" :confirm="__('Delete this parent?')">
                                        <button type="submit" class="font-medium text-red-600 hover:text-red-800">{{ __('Delete') }}</button>
                                    </x-confirm-form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <x-empty-state
                                    :title="__('No parents found')"
                                    :action-label="auth()->user()->can('parents.create') ? __('New Parent') : null"
                                    :action-href="auth()->user()->can('parents.create') ? route('admin.parents.create') : null"
                                />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </x-data-panel>
    </div>
</x-app-layout>
