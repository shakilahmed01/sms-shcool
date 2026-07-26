<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Reports & Exports') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg divide-y divide-gray-100">
                <a href="{{ route('admin.reports.students') }}" class="flex items-start justify-between gap-4 px-6 py-5 hover:bg-gray-50">
                    <div>
                        <div class="text-sm font-semibold text-gray-900">{{ __('Student List') }}</div>
                        <div class="mt-1 text-sm text-gray-600">{{ __('Active enrollments by class / section — Excel & PDF') }}</div>
                    </div>
                    <span class="text-sm text-indigo-600">{{ __('Open') }}</span>
                </a>
                <a href="{{ route('admin.reports.attendance-register') }}" class="flex items-start justify-between gap-4 px-6 py-5 hover:bg-gray-50">
                    <div>
                        <div class="text-sm font-semibold text-gray-900">{{ __('Attendance Register') }}</div>
                        <div class="mt-1 text-sm text-gray-600">{{ __('Monthly day-by-day register for a class section') }}</div>
                    </div>
                    <span class="text-sm text-indigo-600">{{ __('Open') }}</span>
                </a>
                <a href="{{ route('admin.reports.fee-collection') }}" class="flex items-start justify-between gap-4 px-6 py-5 hover:bg-gray-50">
                    <div>
                        <div class="text-sm font-semibold text-gray-900">{{ __('Fee Collection') }}</div>
                        <div class="mt-1 text-sm text-gray-600">{{ __('Daily or monthly payment collections') }}</div>
                    </div>
                    <span class="text-sm text-indigo-600">{{ __('Open') }}</span>
                </a>
                <a href="{{ route('admin.reports.fee-defaulters') }}" class="flex items-start justify-between gap-4 px-6 py-5 hover:bg-gray-50">
                    <div>
                        <div class="text-sm font-semibold text-gray-900">{{ __('Fee Defaulters') }}</div>
                        <div class="mt-1 text-sm text-gray-600">{{ __('Overdue unpaid / partial invoices') }}</div>
                    </div>
                    <span class="text-sm text-indigo-600">{{ __('Open') }}</span>
                </a>
                <a href="{{ route('admin.reports.marksheets') }}" class="flex items-start justify-between gap-4 px-6 py-5 hover:bg-gray-50">
                    <div>
                        <div class="text-sm font-semibold text-gray-900">{{ __('Marksheets') }}</div>
                        <div class="mt-1 text-sm text-gray-600">{{ __('Class marksheet for an exam — Excel & PDF') }}</div>
                    </div>
                    <span class="text-sm text-indigo-600">{{ __('Open') }}</span>
                </a>
                <a href="{{ route('admin.reports.admissions') }}" class="flex items-start justify-between gap-4 px-6 py-5 hover:bg-gray-50">
                    <div>
                        <div class="text-sm font-semibold text-gray-900">{{ __('Admission Register') }}</div>
                        <div class="mt-1 text-sm text-gray-600">{{ __('Applications by session, class, and status') }}</div>
                    </div>
                    <span class="text-sm text-indigo-600">{{ __('Open') }}</span>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
