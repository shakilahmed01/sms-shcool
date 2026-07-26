<x-app-layout>
    <x-slot name="header">
        <x-page-header
            :title="__('Edit Student')"
            :subtitle="$student->full_name.' · '.$student->admission_no"
            :breadcrumbs="[
                ['label' => __('People')],
                ['label' => __('Students'), 'href' => route('admin.students.index')],
                ['label' => $student->full_name],
            ]"
        />
    </x-slot>

    <div class="px-4 pb-8 sm:px-6 lg:px-8">
        <div class="sms-panel mx-auto max-w-2xl p-4 sm:p-8">
            <form method="POST" action="{{ route('admin.students.update', $student) }}" enctype="multipart/form-data" class="space-y-8">
                @method('PUT')
                @include('admin.students._form')
            </form>
        </div>
    </div>
</x-app-layout>
