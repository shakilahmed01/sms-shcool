<aside
    class="fixed inset-y-0 left-0 z-40 flex w-64 flex-col border-r border-slate-200 bg-white transition-transform lg:static lg:translate-x-0"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
>
    <div class="flex h-14 items-center gap-2 border-b border-slate-200 px-4">
        <a href="{{ route('dashboard') }}" class="flex min-w-0 items-center gap-2">
            @if (! empty($school?->logo))
                <img
                    src="{{ Storage::url($school->logo) }}"
                    alt="{{ $school->name ?? config('app.name') }}"
                    class="h-8 w-8 shrink-0 rounded object-contain"
                >
            @else
                <x-application-logo class="h-8 w-auto shrink-0 fill-current text-slate-800" />
            @endif
            <span class="truncate text-sm font-semibold text-slate-900">{{ $school->name ?? config('app.name') }}</span>
        </a>
    </div>

    <nav class="flex-1 space-y-3 overflow-y-auto px-3 py-4">
        <x-sidebar-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
            {{ __('Dashboard') }}
        </x-sidebar-link>

        @if (Auth::user()->hasAnyRole(['super_admin', 'admin']) && Auth::user()->can('academic.view'))
            <x-sidebar-group :title="__('Academic')" :open="request()->routeIs('admin.academic-sessions.*', 'admin.classes.*', 'admin.sections.*', 'admin.subjects.*', 'admin.class-sections.*', 'admin.class-subjects.*')">
                <x-sidebar-link :href="route('admin.academic-sessions.index')" :active="request()->routeIs('admin.academic-sessions.*')">{{ __('Sessions') }}</x-sidebar-link>
                <x-sidebar-link :href="route('admin.classes.index')" :active="request()->routeIs('admin.classes.*')">{{ __('Classes') }}</x-sidebar-link>
                <x-sidebar-link :href="route('admin.sections.index')" :active="request()->routeIs('admin.sections.*')">{{ __('Sections') }}</x-sidebar-link>
                <x-sidebar-link :href="route('admin.subjects.index')" :active="request()->routeIs('admin.subjects.*')">{{ __('Subjects') }}</x-sidebar-link>
                <x-sidebar-link :href="route('admin.class-sections.index')" :active="request()->routeIs('admin.class-sections.*')">{{ __('Class Sections') }}</x-sidebar-link>
                <x-sidebar-link :href="route('admin.class-subjects.index')" :active="request()->routeIs('admin.class-subjects.*')">{{ __('Class Subjects') }}</x-sidebar-link>
            </x-sidebar-group>
        @endif

        @if (Auth::user()->hasAnyRole(['super_admin', 'admin']) && Auth::user()->canAny(['teachers.view', 'students.view', 'parents.view']))
            <x-sidebar-group :title="__('People')" :open="request()->routeIs('admin.teachers.*', 'admin.students.*', 'admin.parents.*', 'admin.enrollments.*')">
                @can('teachers.view')
                    <x-sidebar-link :href="route('admin.teachers.index')" :active="request()->routeIs('admin.teachers.*')">{{ __('Teachers') }}</x-sidebar-link>
                @endcan
                @can('students.view')
                    <x-sidebar-link :href="route('admin.students.index')" :active="request()->routeIs('admin.students.*')">{{ __('Students') }}</x-sidebar-link>
                    <x-sidebar-link :href="route('admin.enrollments.index')" :active="request()->routeIs('admin.enrollments.*')">{{ __('Enrollments') }}</x-sidebar-link>
                @endcan
                @can('parents.view')
                    <x-sidebar-link :href="route('admin.parents.index')" :active="request()->routeIs('admin.parents.*')">{{ __('Parents') }}</x-sidebar-link>
                @endcan
            </x-sidebar-group>
        @endif

        @if (Auth::user()->hasAnyRole(['super_admin', 'admin']) && Auth::user()->can('admissions.view'))
            <x-sidebar-link :href="route('admin.admissions.index')" :active="request()->routeIs('admin.admissions.*')">
                {{ __('Admissions') }}
            </x-sidebar-link>
        @endif

        @if (Auth::user()->canAny(['attendance.view', 'attendance.mark', 'attendance.report']))
            <x-sidebar-group :title="__('Attendance')" :open="request()->routeIs('admin.attendance.*')">
                @canany(['attendance.view', 'attendance.report'])
                    <x-sidebar-link :href="route('admin.attendance.index')" :active="request()->routeIs('admin.attendance.index')">{{ __('By Date') }}</x-sidebar-link>
                @endcanany
                @can('attendance.mark')
                    <x-sidebar-link :href="route('admin.attendance.create')" :active="request()->routeIs('admin.attendance.create', 'admin.attendance.store')">{{ __('Mark Attendance') }}</x-sidebar-link>
                @endcan
                @can('attendance.report')
                    <x-sidebar-link :href="route('admin.attendance.reports.daily')" :active="request()->routeIs('admin.attendance.reports.*')">{{ __('Reports') }}</x-sidebar-link>
                @endcan
            </x-sidebar-group>
        @endif

        @if (Auth::user()->canAny(['timetable.view', 'timetable.manage']))
            <x-sidebar-group :title="__('Timetable')" :open="request()->routeIs('admin.timetables.*', 'admin.periods.*')">
                <x-sidebar-link :href="route('admin.timetables.index')" :active="request()->routeIs('admin.timetables.*')">{{ __('Class Timetable') }}</x-sidebar-link>
                @can('timetable.manage')
                    <x-sidebar-link :href="route('admin.periods.index')" :active="request()->routeIs('admin.periods.*')">{{ __('Periods') }}</x-sidebar-link>
                @endcan
            </x-sidebar-group>
        @endif

        @if (Auth::user()->canAny(['exams.view', 'exams.manage', 'results.view', 'results.enter', 'results.publish']))
            <x-sidebar-group :title="__('Exams')" :open="request()->routeIs('admin.exams.*', 'admin.results.*', 'admin.grades.*')">
                @canany(['exams.view', 'exams.manage'])
                    <x-sidebar-link :href="route('admin.exams.index')" :active="request()->routeIs('admin.exams.*')">{{ __('Exams') }}</x-sidebar-link>
                @endcanany
                @canany(['results.view', 'results.enter', 'results.publish'])
                    <x-sidebar-link :href="route('admin.results.index')" :active="request()->routeIs('admin.results.*')">{{ __('Results') }}</x-sidebar-link>
                @endcanany
                @can('exams.manage')
                    <x-sidebar-link :href="route('admin.grades.index')" :active="request()->routeIs('admin.grades.*')">{{ __('Grade Scale') }}</x-sidebar-link>
                @endcan
            </x-sidebar-group>
        @endif

        @if (Auth::user()->canAny(['fees.view', 'fees.manage', 'payments.view', 'payments.collect']) && Auth::user()->hasAnyRole(['super_admin', 'admin', 'accountant']))
            <x-sidebar-group :title="__('Fees')" :open="request()->routeIs('admin.fee-types.*', 'admin.fee-structures.*', 'admin.invoices.*', 'admin.payments.*')">
                @canany(['fees.view', 'fees.manage'])
                    <x-sidebar-link :href="route('admin.fee-types.index')" :active="request()->routeIs('admin.fee-types.*')">{{ __('Fee Types') }}</x-sidebar-link>
                    <x-sidebar-link :href="route('admin.fee-structures.index')" :active="request()->routeIs('admin.fee-structures.*')">{{ __('Structures') }}</x-sidebar-link>
                    <x-sidebar-link :href="route('admin.invoices.index')" :active="request()->routeIs('admin.invoices.*')">{{ __('Invoices') }}</x-sidebar-link>
                @endcanany
                @canany(['payments.view', 'payments.collect'])
                    <x-sidebar-link :href="route('admin.payments.index')" :active="request()->routeIs('admin.payments.*')">{{ __('Payments') }}</x-sidebar-link>
                @endcanany
                @can('payments.collect')
                    <x-sidebar-link :href="route('admin.payments.create')" :active="request()->routeIs('admin.payments.create')">{{ __('Collect Payment') }}</x-sidebar-link>
                @endcan
            </x-sidebar-group>
        @endif

        @if (Auth::user()->canAny(['notices.view', 'notices.manage']))
            <x-sidebar-group :title="__('Notices')" :open="request()->routeIs('notices.*', 'admin.notices.*')">
                <x-sidebar-link :href="route('notices.index')" :active="request()->routeIs('notices.*')">{{ __('Notice Board') }}</x-sidebar-link>
                @can('notices.manage')
                    <x-sidebar-link :href="route('admin.notices.index')" :active="request()->routeIs('admin.notices.*')">{{ __('Manage') }}</x-sidebar-link>
                @endcan
            </x-sidebar-group>
        @endif

        @can('reports.view')
            <x-sidebar-group :title="__('Reports')" :open="request()->routeIs('admin.reports.*')">
                <x-sidebar-link :href="route('admin.reports.index')" :active="request()->routeIs('admin.reports.index')">{{ __('All Reports') }}</x-sidebar-link>
                <x-sidebar-link :href="route('admin.reports.students')" :active="request()->routeIs('admin.reports.students')">{{ __('Student List') }}</x-sidebar-link>
                <x-sidebar-link :href="route('admin.reports.fee-collection')" :active="request()->routeIs('admin.reports.fee-collection')">{{ __('Fee Collection') }}</x-sidebar-link>
                <x-sidebar-link :href="route('admin.reports.fee-defaulters')" :active="request()->routeIs('admin.reports.fee-defaulters')">{{ __('Defaulters') }}</x-sidebar-link>
            </x-sidebar-group>
        @endcan

        @if (Auth::user()->hasAnyRole(['super_admin', 'admin']) && Auth::user()->can('settings.view'))
            <x-sidebar-link :href="route('admin.settings.edit')" :active="request()->routeIs('admin.settings.*')">
                {{ __('School Settings') }}
            </x-sidebar-link>
        @endif
    </nav>
</aside>
