<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Fee Structures') }}</h2>
            @can('fees.manage')
                <a href="{{ route('admin.fee-structures.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">{{ __('New Structure') }}</a>
            @endcan
        </div>
    </x-slot>
    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <x-flash />
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Session') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Class') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Fee Type') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Amount') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Due Day') }}</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($structures as $structure)
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $structure->academicSession->name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ $structure->schoolClass->name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ $structure->feeType->name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ number_format($structure->amount, 2) }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $structure->due_day ?: '—' }}</td>
                                <td class="px-6 py-4 text-sm text-right space-x-2">
                                    @can('fees.manage')
                                        <a href="{{ route('admin.fee-structures.edit', $structure) }}" class="text-indigo-600 hover:text-indigo-900">{{ __('Edit') }}</a>
                                        <form method="POST" action="{{ route('admin.fee-structures.destroy', $structure) }}" class="inline" onsubmit="return confirm('Delete this structure?');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900">{{ __('Delete') }}</button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-6 py-8 text-center text-sm text-gray-500">{{ __('No fee structures yet.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
