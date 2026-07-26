<x-app-layout>
    <x-slot name="header">
        <x-page-header :title="__('Dashboard')" />
    </x-slot>

    <div class="px-4 pb-8 sm:px-6 lg:px-8">
        <div class="sms-panel p-6 text-sm text-slate-600">
            {{ __('Your account is ready. Use the sidebar to open notices and other available pages.') }}
        </div>
    </div>
</x-app-layout>
