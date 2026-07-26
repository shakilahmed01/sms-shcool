<x-app-layout>
    <x-slot name="header">
        <x-page-header :title="__('Exams')" :breadcrumbs="[['label' => __('Exams')]]">
            <x-slot name="actions">
                @can('exams.manage')
                    <a href="{{ route('admin.grades.index') }}" class="text-sm sms-link font-medium">{{ __('Grade Scale') }}</a>
                    <a href="{{ route('admin.exams.create') }}" class="inline-flex items-center rounded-md bg-slate-800 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white hover:bg-slate-700">{{ __('New Exam') }}</a>
                @endcan
            </x-slot>
        </x-page-header>
    </x-slot>
    <div class="space-y-4 px-4 pb-8 sm:px-6 lg:px-8">
        <x-filter-bar :action="route('admin.exams.index')">
            <x-list-filters :filters="$filters" :sessions="$sessions" :show-class="false" :search-placeholder="__('Exam name')" />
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
            @if ($exams->hasPages())
                <x-slot name="footer">{{ $exams->links() }}</x-slot>
            @endif
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Name') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Session') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Dates') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Status') }}</th>
                        <th class="px-4 py-3 text-right text-xs font-medium uppercase text-slate-500 sm:px-6">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($exams as $exam)
                        <tr class="hover:bg-slate-50/80">
                            <td class="px-4 py-3 text-sm font-medium sm:px-6">
                                <a href="{{ route('admin.exams.show', $exam) }}" class="sms-link">{{ $exam->name }}</a>
                            </td>
                            <td class="px-4 py-3 text-sm text-slate-600 sm:px-6">{{ $exam->academicSession->name }}</td>
                            <td class="px-4 py-3 text-sm text-slate-600 sm:px-6">{{ $exam->start_date->format('Y-m-d') }} → {{ $exam->end_date->format('Y-m-d') }}</td>
                            <td class="px-4 py-3 text-sm sm:px-6">
                                @php
                                    $tone = match ($exam->status) {
                                        \App\Enums\ExamStatus::Published => 'success',
                                        \App\Enums\ExamStatus::Active => 'info',
                                        default => 'neutral',
                                    };
                                @endphp
                                <x-status-badge :status="$tone" :label="$exam->status->label()" />
                            </td>
                            <td class="px-4 py-3 text-right text-sm sm:px-6">
                                <a href="{{ route('admin.exams.show', $exam) }}" class="sms-link font-medium">{{ __('Open') }}</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5"><x-empty-state :title="__('No exams found')" /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </x-data-panel>
    </div>
</x-app-layout>
