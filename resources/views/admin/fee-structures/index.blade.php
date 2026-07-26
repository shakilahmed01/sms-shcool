<x-app-layout>
    <x-slot name="header">
        <x-page-header :title="__('Fee Structures')" :breadcrumbs="[['label' => __('Fees')], ['label' => __('Structures')]]">
            <x-slot name="actions">
                @can('fees.manage')
                    <a href="{{ route('admin.fee-structures.create') }}" class="inline-flex items-center rounded-md bg-slate-800 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white hover:bg-slate-700">{{ __('New Structure') }}</a>
                @endcan
            </x-slot>
        </x-page-header>
    </x-slot>
    <div class="space-y-4 px-4 pb-8 sm:px-6 lg:px-8">
        <x-filter-bar :action="route('admin.fee-structures.index')">
            <x-list-filters :filters="$filters" :sessions="$sessions" :classes="$classes" :show-search="false" />
            <div>
                <x-input-label for="fee_type_id" :value="__('Fee Type')" />
                <select id="fee_type_id" name="fee_type_id" class="sms-input">
                    <option value="">{{ __('All types') }}</option>
                    @foreach ($feeTypes as $feeType)
                        <option value="{{ $feeType->id }}" @selected((int) ($filters['fee_type_id'] ?? 0) === $feeType->id)>{{ $feeType->name }}</option>
                    @endforeach
                </select>
            </div>
        </x-filter-bar>
        <x-data-panel>
            @if ($structures->hasPages())
                <x-slot name="footer">{{ $structures->links() }}</x-slot>
            @endif
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Session') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Class') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Fee Type') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Amount') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Due Day') }}</th>
                        <th class="px-4 py-3 text-right text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($structures as $structure)
                        <tr class="hover:bg-slate-50/80">
                            <td class="px-4 py-3 text-sm text-slate-600 sm:px-6">{{ $structure->academicSession->name }}</td>
                            <td class="px-4 py-3 text-sm text-slate-900 sm:px-6">{{ $structure->schoolClass->name }}</td>
                            <td class="px-4 py-3 text-sm text-slate-900 sm:px-6">{{ $structure->feeType->name }}</td>
                            <td class="px-4 py-3 text-sm text-slate-900 sm:px-6">{{ number_format($structure->amount, 2) }}</td>
                            <td class="px-4 py-3 text-sm text-slate-600 sm:px-6">{{ $structure->due_day ?: '—' }}</td>
                            <td class="space-x-3 whitespace-nowrap px-4 py-3 text-right text-sm sm:px-6">
                                @can('fees.manage')
                                    <a href="{{ route('admin.fee-structures.edit', $structure) }}" class="sms-link font-medium">{{ __('Edit') }}</a>
                                    <x-confirm-form :action="route('admin.fee-structures.destroy', $structure)" :confirm="__('Delete this structure?')">
                                        <button type="submit" class="font-medium text-red-600 hover:text-red-800">{{ __('Delete') }}</button>
                                    </x-confirm-form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><x-empty-state :title="__('No fee structures found')" /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </x-data-panel>
    </div>
</x-app-layout>
