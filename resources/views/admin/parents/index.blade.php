<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Parents') }}</h2>
            @can('parents.create')
                <a href="{{ route('admin.parents.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                    {{ __('New Parent') }}
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <x-flash />

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Name') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Email') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Phone') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Occupation') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Linked Students') }}</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($parents as $parent)
                            <tr>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $parent->user->name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $parent->user->email }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $parent->phone ?: '—' }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $parent->occupation ?: '—' }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    @if ($parent->students->isEmpty())
                                        —
                                    @else
                                        <ul class="list-disc list-inside space-y-0.5">
                                            @foreach ($parent->students as $student)
                                                <li>
                                                    {{ $student->admission_no }} — {{ $student->full_name }}
                                                    <span class="text-gray-400">({{ $student->pivot->relation->label() }})</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-right space-x-2 whitespace-nowrap">
                                    @can('parents.update')
                                        <a href="{{ route('admin.parents.edit', $parent) }}" class="text-indigo-600 hover:text-indigo-900">{{ __('Edit') }}</a>
                                    @endcan
                                    @can('parents.delete')
                                        <form method="POST" action="{{ route('admin.parents.destroy', $parent) }}" class="inline" onsubmit="return confirm('Delete this parent?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900">{{ __('Delete') }}</button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-6 py-8 text-center text-sm text-gray-500">{{ __('No parents yet.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
