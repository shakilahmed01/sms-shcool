<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Attendance Register') }}</h2>
            <a href="{{ route('admin.reports.index') }}" class="text-sm text-gray-600 hover:text-gray-900">{{ __('All Reports') }}</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <form method="GET" action="{{ route('admin.reports.attendance-register') }}" class="bg-white shadow sm:rounded-lg p-4 grid grid-cols-1 sm:grid-cols-5 gap-4">
                <div>
                    <x-input-label for="month" :value="__('Month')" />
                    <x-text-input id="month" name="month" type="month" class="mt-1 block w-full" :value="old('month', $filters['month'] ?? now()->format('Y-m'))" required />
                </div>
                <div>
                    <x-input-label for="academic_session_id" :value="__('Session')" />
                    <select id="academic_session_id" name="academic_session_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                        @foreach ($sessions as $session)
                            <option value="{{ $session->id }}" @selected((int) ($filters['academic_session_id'] ?? $currentSession?->id) === $session->id)>{{ $session->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="class_id" :value="__('Class')" />
                    <select id="class_id" name="class_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                        <option value="">{{ __('— Select —') }}</option>
                        @foreach ($classes as $class)
                            <option value="{{ $class->id }}" @selected((int) ($filters['class_id'] ?? 0) === $class->id)>{{ $class->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="section_id" :value="__('Section')" />
                    <select id="section_id" name="section_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                        <option value="">{{ __('— Select —') }}</option>
                        @foreach ($sections as $section)
                            <option value="{{ $section->id }}" @selected((int) ($filters['section_id'] ?? 0) === $section->id)>{{ $section->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-end">
                    <x-primary-button>{{ __('Generate') }}</x-primary-button>
                </div>
            </form>

            @include('admin.reports._export-buttons', ['ready' => (bool) $report])

            @if ($report)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-xs">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-2 py-2 text-left font-medium text-gray-500 sticky left-0 bg-gray-50">{{ __('Student') }}</th>
                                @foreach ($report['days'] as $day)
                                    <th class="px-1 py-2 text-center font-medium text-gray-500">{{ \Carbon\Carbon::parse($day)->format('d') }}</th>
                                @endforeach
                                <th class="px-2 py-2 text-left font-medium text-gray-500">%</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($report['students'] as $row)
                                <tr>
                                    <td class="px-2 py-2 whitespace-nowrap sticky left-0 bg-white">
                                        {{ $row['enrollment']->roll_no }}. {{ $row['enrollment']->student->full_name }}
                                    </td>
                                    @foreach ($report['days'] as $day)
                                        @php $att = $row['by_date']->get($day); @endphp
                                        <td class="px-1 py-2 text-center text-gray-700">
                                            {{ $att ? strtoupper(substr($att->status->value, 0, 1)) : '' }}
                                        </td>
                                    @endforeach
                                    <td class="px-2 py-2">{{ $row['percent'] }}%</td>
                                </tr>
                            @empty
                                <tr><td colspan="{{ count($report['days']) + 2 }}" class="px-4 py-8 text-center text-sm text-gray-500">{{ __('No active enrollments.') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <p class="text-xs text-gray-500">{{ __('Legend: P = Present, A = Absent, L = Late, E = Excused') }}</p>
            @endif
        </div>
    </div>
</x-app-layout>
