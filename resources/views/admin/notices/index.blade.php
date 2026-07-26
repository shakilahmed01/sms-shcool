<x-app-layout>
    <x-slot name="header">
        <x-page-header :title="__('Manage Notices')" :breadcrumbs="[['label' => __('Notices')]]">
            <x-slot name="actions">
                <a href="{{ route('admin.notices.create') }}" class="inline-flex items-center rounded-md bg-slate-800 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white hover:bg-slate-700">{{ __('New Notice') }}</a>
            </x-slot>
        </x-page-header>
    </x-slot>
    <div class="space-y-4 px-4 pb-8 sm:px-6 lg:px-8">
        <x-filter-bar :action="route('admin.notices.index')">
            <x-list-filters :filters="$filters" :show-session="false" :show-class="false" :search-placeholder="__('Title or body')" />
            <div>
                <x-input-label for="audience" :value="__('Audience')" />
                <select id="audience" name="audience" class="sms-input">
                    <option value="">{{ __('All audiences') }}</option>
                    @foreach ($audiences as $audience)
                        <option value="{{ $audience->value }}" @selected(($filters['audience'] ?? '') === $audience->value)>{{ $audience->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <x-input-label for="published" :value="__('Published')" />
                <select id="published" name="published" class="sms-input">
                    <option value="">{{ __('All') }}</option>
                    <option value="1" @selected(($filters['published'] ?? '') === '1')>{{ __('Published') }}</option>
                    <option value="0" @selected(($filters['published'] ?? '') === '0')>{{ __('Draft') }}</option>
                </select>
            </div>
        </x-filter-bar>
        <x-data-panel>
            @if ($notices->hasPages())
                <x-slot name="footer">{{ $notices->links() }}</x-slot>
            @endif
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Title') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Audience') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Published') }}</th>
                        <th class="px-4 py-3 text-right text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($notices as $notice)
                        <tr class="hover:bg-slate-50/80">
                            <td class="px-4 py-3 text-sm font-medium sm:px-6">
                                <a href="{{ route('admin.notices.show', $notice) }}" class="sms-link">{{ $notice->title }}</a>
                            </td>
                            <td class="px-4 py-3 text-sm text-slate-600 sm:px-6">{{ $notice->audience->label() }}</td>
                            <td class="px-4 py-3 text-sm text-slate-600 sm:px-6">{{ $notice->published_at?->format('Y-m-d H:i') ?? __('Draft') }}</td>
                            <td class="space-x-3 whitespace-nowrap px-4 py-3 text-right text-sm sm:px-6">
                                <a href="{{ route('admin.notices.edit', $notice) }}" class="sms-link font-medium">{{ __('Edit') }}</a>
                                <x-confirm-form :action="route('admin.notices.destroy', $notice)" :confirm="__('Delete this notice?')">
                                    <button type="submit" class="font-medium text-red-600 hover:text-red-800">{{ __('Delete') }}</button>
                                </x-confirm-form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4"><x-empty-state :title="__('No notices found')" :action-label="__('New Notice')" :action-href="route('admin.notices.create')" /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </x-data-panel>
    </div>
</x-app-layout>
