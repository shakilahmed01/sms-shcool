<div class="bg-white shadow sm:rounded-lg p-6 space-y-6">
    <div class="border-b border-gray-200 pb-4">
        <h3 class="text-lg font-semibold text-gray-900">{{ $exam->name }}</h3>
        <p class="text-sm text-gray-600">{{ $exam->academicSession->name }}</p>
        <p class="mt-2 text-sm text-gray-800">
            <strong>{{ $enrollment->student->full_name }}</strong>
            ({{ $enrollment->student->admission_no }})
            · {{ $enrollment->schoolClass->name }}-{{ $enrollment->section->name }}
            · {{ __('Roll') }} {{ $enrollment->roll_no }}
        </p>
    </div>

    <table class="min-w-full divide-y divide-gray-200 text-sm">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-4 py-2 text-left font-medium text-gray-500 uppercase">{{ __('Subject') }}</th>
                <th class="px-4 py-2 text-left font-medium text-gray-500 uppercase">{{ __('Full') }}</th>
                <th class="px-4 py-2 text-left font-medium text-gray-500 uppercase">{{ __('Obtained') }}</th>
                <th class="px-4 py-2 text-left font-medium text-gray-500 uppercase">{{ __('Pass') }}</th>
                <th class="px-4 py-2 text-left font-medium text-gray-500 uppercase">{{ __('Grade') }}</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @foreach ($rows as $row)
                <tr>
                    <td class="px-4 py-2">{{ $row['schedule']->subject->name }}</td>
                    <td class="px-4 py-2">{{ $row['schedule']->full_marks }}</td>
                    <td class="px-4 py-2">{{ $row['mark']?->marks_obtained ?? '—' }}</td>
                    <td class="px-4 py-2">{{ $row['schedule']->pass_marks }}</td>
                    <td class="px-4 py-2">{{ $row['mark']?->grade ?? '—' }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="bg-gray-50 font-semibold">
                <td class="px-4 py-2">{{ __('Total') }}</td>
                <td class="px-4 py-2">{{ $total_full }}</td>
                <td class="px-4 py-2">{{ $total_obtained }}</td>
                <td class="px-4 py-2" colspan="2">{{ $percent }}% · {{ $overall_grade ?? '—' }}</td>
            </tr>
        </tfoot>
    </table>
</div>
