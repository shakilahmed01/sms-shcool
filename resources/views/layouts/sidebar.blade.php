<aside
    class="fixed inset-y-0 left-0 z-50 flex w-72 max-w-[85vw] flex-col border-r border-slate-200 bg-white shadow-2xl lg:shadow-none transition-transform duration-200 ease-in-out lg:static lg:translate-x-0"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    @click="if ($event.target.closest('a') && window.innerWidth < 1024) sidebarOpen = false"
>
    <!-- Brand / School Header -->
    <div class="flex h-14 items-center justify-between border-b border-slate-200 px-4">
        <a href="{{ route('dashboard') }}" class="flex min-w-0 items-center gap-3 group">
            @if (! empty($school?->logo))
                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-slate-50 p-1 border border-slate-200">
                    <img
                        src="{{ $school->logo_url ?? Storage::url($school->logo) }}"
                        alt="{{ $school->name ?? config('app.name') }}"
                        class="h-6 w-6 rounded object-contain"
                    >
                </div>
            @else
                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-slate-900 text-white shadow-xs">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342" />
                    </svg>
                </div>
            @endif
            <div class="min-w-0">
                <span class="block truncate text-sm font-bold text-slate-900 leading-tight">{{ $school->name ?? config('app.name') }}</span>
                <span class="block text-[11px] text-slate-500 font-medium">Administration</span>
            </div>
        </a>

        <!-- Mobile close button -->
        <button
            @click="sidebarOpen = false"
            type="button"
            class="flex h-9 w-9 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100 hover:text-slate-800 lg:hidden"
            aria-label="{{ __('Close menu') }}"
        >
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <!-- Quick Search Pill in Sidebar -->
    <div class="px-3 pt-3">
        <button
            type="button"
            @click="commandPaletteOpen = true"
            class="group flex w-full items-center justify-between rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-semibold text-black transition hover:border-slate-300 hover:bg-white"
        >
            <div class="flex items-center gap-2">
                <svg class="h-4 w-4 text-slate-700 group-hover:text-black transition" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
                <span>{{ __('Search or jump to...') }}</span>
            </div>
            <kbd class="rounded border border-slate-200 bg-white px-1.5 py-0.5 text-[10px] font-semibold text-slate-500">Ctrl+K</kbd>
        </button>
    </div>

    <!-- Navigation Scroll -->
    <nav class="flex-1 space-y-2 overflow-y-auto px-3 py-3 text-sm">
        <x-sidebar-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
            <svg class="h-4 w-4 shrink-0 text-slate-700 group-hover:text-black" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
            </svg>
            <span>{{ __('Dashboard') }}</span>
        </x-sidebar-link>

        @if (Auth::user()->hasAnyRole(['super_admin', 'admin']) && Auth::user()->can('academic.view'))
            <x-sidebar-group :title="__('Academic')" :open="request()->routeIs('admin.academic-sessions.*', 'admin.classes.*', 'admin.sections.*', 'admin.subjects.*', 'admin.class-sections.*', 'admin.class-subjects.*')">
                <x-sidebar-link :href="route('admin.academic-sessions.index')" :active="request()->routeIs('admin.academic-sessions.*')">
                    <span class="h-1.5 w-1.5 rounded-full bg-slate-400 group-hover:bg-black"></span>
                    {{ __('Sessions') }}
                </x-sidebar-link>
                <x-sidebar-link :href="route('admin.classes.index')" :active="request()->routeIs('admin.classes.*')">
                    <span class="h-1.5 w-1.5 rounded-full bg-slate-400 group-hover:bg-black"></span>
                    {{ __('Classes') }}
                </x-sidebar-link>
                <x-sidebar-link :href="route('admin.sections.index')" :active="request()->routeIs('admin.sections.*')">
                    <span class="h-1.5 w-1.5 rounded-full bg-slate-400 group-hover:bg-black"></span>
                    {{ __('Sections') }}
                </x-sidebar-link>
                <x-sidebar-link :href="route('admin.subjects.index')" :active="request()->routeIs('admin.subjects.*')">
                    <span class="h-1.5 w-1.5 rounded-full bg-slate-400 group-hover:bg-black"></span>
                    {{ __('Subjects') }}
                </x-sidebar-link>
                <x-sidebar-link :href="route('admin.class-sections.index')" :active="request()->routeIs('admin.class-sections.*')">
                    <span class="h-1.5 w-1.5 rounded-full bg-slate-400 group-hover:bg-black"></span>
                    {{ __('Class Sections') }}
                </x-sidebar-link>
                <x-sidebar-link :href="route('admin.class-subjects.index')" :active="request()->routeIs('admin.class-subjects.*')">
                    <span class="h-1.5 w-1.5 rounded-full bg-slate-400 group-hover:bg-black"></span>
                    {{ __('Class Subjects') }}
                </x-sidebar-link>
            </x-sidebar-group>
        @endif

        @if (Auth::user()->hasAnyRole(['super_admin', 'admin']) && Auth::user()->canAny(['teachers.view', 'students.view', 'parents.view']))
            <x-sidebar-group :title="__('People')" :open="request()->routeIs('admin.teachers.*', 'admin.students.*', 'admin.parents.*', 'admin.enrollments.*')">
                @can('teachers.view')
                    <x-sidebar-link :href="route('admin.teachers.index')" :active="request()->routeIs('admin.teachers.*')">
                        <span class="h-1.5 w-1.5 rounded-full bg-slate-400 group-hover:bg-black"></span>
                        {{ __('Teachers') }}
                    </x-sidebar-link>
                @endcan
                @can('students.view')
                    <x-sidebar-link :href="route('admin.students.index')" :active="request()->routeIs('admin.students.*')">
                        <span class="h-1.5 w-1.5 rounded-full bg-slate-400 group-hover:bg-black"></span>
                        {{ __('Students') }}
                    </x-sidebar-link>
                    <x-sidebar-link :href="route('admin.enrollments.index')" :active="request()->routeIs('admin.enrollments.*')">
                        <span class="h-1.5 w-1.5 rounded-full bg-slate-400 group-hover:bg-black"></span>
                        {{ __('Enrollments') }}
                    </x-sidebar-link>
                @endcan
                @can('parents.view')
                    <x-sidebar-link :href="route('admin.parents.index')" :active="request()->routeIs('admin.parents.*')">
                        <span class="h-1.5 w-1.5 rounded-full bg-slate-400 group-hover:bg-black"></span>
                        {{ __('Parents') }}
                    </x-sidebar-link>
                @endcan
            </x-sidebar-group>
        @endif

        @if (Auth::user()->hasAnyRole(['super_admin', 'admin']) && Auth::user()->can('admissions.view'))
            <x-sidebar-link :href="route('admin.admissions.index')" :active="request()->routeIs('admin.admissions.*')">
                <svg class="h-4 w-4 shrink-0 text-slate-700 group-hover:text-black" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z" />
                </svg>
                <span>{{ __('Admissions') }}</span>
            </x-sidebar-link>
        @endif

        @if (Auth::user()->canAny(['attendance.view', 'attendance.mark', 'attendance.report']))
            <x-sidebar-group :title="__('Attendance')" :open="request()->routeIs('admin.attendance.*')">
                @canany(['attendance.view', 'attendance.report'])
                    <x-sidebar-link :href="route('admin.attendance.index')" :active="request()->routeIs('admin.attendance.index')">
                        <span class="h-1.5 w-1.5 rounded-full bg-slate-400 group-hover:bg-black"></span>
                        {{ __('By Date') }}
                    </x-sidebar-link>
                @endcanany
                @can('attendance.mark')
                    <x-sidebar-link :href="route('admin.attendance.create')" :active="request()->routeIs('admin.attendance.create', 'admin.attendance.store')">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                        {{ __('Mark Attendance') }}
                    </x-sidebar-link>
                @endcan
                @can('attendance.report')
                    <x-sidebar-link :href="route('admin.attendance.reports.daily')" :active="request()->routeIs('admin.attendance.reports.*')">
                        <span class="h-1.5 w-1.5 rounded-full bg-slate-400 group-hover:bg-black"></span>
                        {{ __('Reports') }}
                    </x-sidebar-link>
                @endcan
            </x-sidebar-group>
        @endif

        @if (Auth::user()->canAny(['timetable.view', 'timetable.manage']))
            <x-sidebar-group :title="__('Timetable')" :open="request()->routeIs('admin.timetables.*', 'admin.periods.*')">
                <x-sidebar-link :href="route('admin.timetables.index')" :active="request()->routeIs('admin.timetables.*')">
                    <span class="h-1.5 w-1.5 rounded-full bg-slate-400 group-hover:bg-black"></span>
                    {{ __('Class Timetable') }}
                </x-sidebar-link>
                @can('timetable.manage')
                    <x-sidebar-link :href="route('admin.periods.index')" :active="request()->routeIs('admin.periods.*')">
                        <span class="h-1.5 w-1.5 rounded-full bg-slate-400 group-hover:bg-black"></span>
                        {{ __('Periods') }}
                    </x-sidebar-link>
                @endcan
            </x-sidebar-group>
        @endif

        @if (Auth::user()->canAny(['exams.view', 'exams.manage', 'results.view', 'results.enter', 'results.publish']))
            <x-sidebar-group :title="__('Exams')" :open="request()->routeIs('admin.exams.*', 'admin.results.*', 'admin.grades.*')">
                @canany(['exams.view', 'exams.manage'])
                    <x-sidebar-link :href="route('admin.exams.index')" :active="request()->routeIs('admin.exams.*')">
                        <span class="h-1.5 w-1.5 rounded-full bg-slate-400 group-hover:bg-black"></span>
                        {{ __('Exams') }}
                    </x-sidebar-link>
                @endcanany
                @canany(['results.view', 'results.enter', 'results.publish'])
                    <x-sidebar-link :href="route('admin.results.index')" :active="request()->routeIs('admin.results.*')">
                        <span class="h-1.5 w-1.5 rounded-full bg-slate-400 group-hover:bg-black"></span>
                        {{ __('Results') }}
                    </x-sidebar-link>
                @endcanany
                @can('exams.manage')
                    <x-sidebar-link :href="route('admin.grades.index')" :active="request()->routeIs('admin.grades.*')">
                        <span class="h-1.5 w-1.5 rounded-full bg-slate-400 group-hover:bg-black"></span>
                        {{ __('Grade Scale') }}
                    </x-sidebar-link>
                @endcan
            </x-sidebar-group>
        @endif

        @if (Auth::user()->canAny(['fees.view', 'fees.manage', 'payments.view', 'payments.collect']) && Auth::user()->hasAnyRole(['super_admin', 'admin', 'accountant']))
            <x-sidebar-group :title="__('Fees & Finance')" :open="request()->routeIs('admin.fee-types.*', 'admin.fee-structures.*', 'admin.invoices.*', 'admin.payments.*')">
                @canany(['fees.view', 'fees.manage'])
                    <x-sidebar-link :href="route('admin.fee-types.index')" :active="request()->routeIs('admin.fee-types.*')">
                        <span class="h-1.5 w-1.5 rounded-full bg-slate-400 group-hover:bg-black"></span>
                        {{ __('Fee Types') }}
                    </x-sidebar-link>
                    <x-sidebar-link :href="route('admin.fee-structures.index')" :active="request()->routeIs('admin.fee-structures.*')">
                        <span class="h-1.5 w-1.5 rounded-full bg-slate-400 group-hover:bg-black"></span>
                        {{ __('Structures') }}
                    </x-sidebar-link>
                    <x-sidebar-link :href="route('admin.invoices.index')" :active="request()->routeIs('admin.invoices.*')">
                        <span class="h-1.5 w-1.5 rounded-full bg-slate-400 group-hover:bg-black"></span>
                        {{ __('Invoices') }}
                    </x-sidebar-link>
                @endcanany
                @canany(['payments.view', 'payments.collect'])
                    <x-sidebar-link :href="route('admin.payments.index')" :active="request()->routeIs('admin.payments.*')">
                        <span class="h-1.5 w-1.5 rounded-full bg-slate-400 group-hover:bg-black"></span>
                        {{ __('Payments') }}
                    </x-sidebar-link>
                @endcanany
                @can('payments.collect')
                    <x-sidebar-link :href="route('admin.payments.create')" :active="request()->routeIs('admin.payments.create')">
                        <span class="h-1.5 w-1.5 rounded-full bg-teal-500"></span>
                        {{ __('Collect Payment') }}
                    </x-sidebar-link>
                @endcan
            </x-sidebar-group>
        @endif

        @if (Auth::user()->canAny(['notices.view', 'notices.manage']))
            <x-sidebar-group :title="__('Notices')" :open="request()->routeIs('notices.*', 'admin.notices.*')">
                <x-sidebar-link :href="route('notices.index')" :active="request()->routeIs('notices.*')">
                    <span class="h-1.5 w-1.5 rounded-full bg-slate-400 group-hover:bg-black"></span>
                    {{ __('Notice Board') }}
                </x-sidebar-link>
                @can('notices.manage')
                    <x-sidebar-link :href="route('admin.notices.index')" :active="request()->routeIs('admin.notices.*')">
                        <span class="h-1.5 w-1.5 rounded-full bg-slate-400 group-hover:bg-black"></span>
                        {{ __('Manage Notices') }}
                    </x-sidebar-link>
                @endcan
            </x-sidebar-group>
        @endif

        @can('reports.view')
            <x-sidebar-group :title="__('Reports & Analytics')" :open="request()->routeIs('admin.reports.*')">
                <x-sidebar-link :href="route('admin.reports.index')" :active="request()->routeIs('admin.reports.index')">
                    <span class="h-1.5 w-1.5 rounded-full bg-slate-400 group-hover:bg-black"></span>
                    {{ __('All Reports') }}
                </x-sidebar-link>
                <x-sidebar-link :href="route('admin.reports.students')" :active="request()->routeIs('admin.reports.students')">
                    <span class="h-1.5 w-1.5 rounded-full bg-slate-400 group-hover:bg-black"></span>
                    {{ __('Student List') }}
                </x-sidebar-link>
                <x-sidebar-link :href="route('admin.reports.fee-collection')" :active="request()->routeIs('admin.reports.fee-collection')">
                    <span class="h-1.5 w-1.5 rounded-full bg-slate-400 group-hover:bg-black"></span>
                    {{ __('Fee Collection') }}
                </x-sidebar-link>
                <x-sidebar-link :href="route('admin.reports.fee-defaulters')" :active="request()->routeIs('admin.reports.fee-defaulters')">
                    <span class="h-1.5 w-1.5 rounded-full bg-rose-400"></span>
                    {{ __('Defaulters') }}
                </x-sidebar-link>
            </x-sidebar-group>
        @endcan

        @if (Auth::user()->hasAnyRole(['super_admin', 'admin']) && Auth::user()->can('settings.view'))
            <div class="pt-2">
                <x-sidebar-link :href="route('admin.settings.edit')" :active="request()->routeIs('admin.settings.*')">
                    <svg class="h-4 w-4 shrink-0 text-slate-700 group-hover:text-black" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7.723 7.723 0 0 1 0 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.991a6.932 6.932 0 0 1 0-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    </svg>
                    <span>{{ __('School Settings') }}</span>
                </x-sidebar-link>
            </div>
        @endif
    </nav>

    <!-- Bottom User Profile Card -->
    <div class="border-t border-slate-200 p-3 bg-slate-50/50">
        <div class="flex items-center justify-between rounded-lg p-2 transition hover:bg-white border border-transparent hover:border-slate-200">
            <div class="flex items-center gap-2.5 min-w-0">
                <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-slate-900 text-xs font-bold text-white">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <div class="truncate text-xs font-semibold text-black">{{ Auth::user()->name }}</div>
                    <div class="truncate text-[10px] font-medium text-slate-600 capitalize">{{ Auth::user()->getRoleNames()->first() ?? 'User' }}</div>
                </div>
            </div>
            <a href="{{ route('profile.edit') }}" class="rounded-lg p-1 text-slate-700 hover:bg-slate-100 hover:text-black" title="{{ __('Profile settings') }}">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.343 3.94c.09-.542.56-.94 1.11-.94h1.093c.55 0 1.02.398 1.11.94l.149.894c.07.424.384.764.78.93.398.164.855.142 1.205-.108l.737-.527a1.125 1.125 0 0 1 1.45.12l.773.774c.39.389.44 1 .12 1.45l-.527.737c-.25.35-.272.806-.107 1.204.165.397.505.71.93.78l.893.15c.543.09.94.559.94 1.109v1.094c0 .55-.397 1.02-.94 1.11l-.894.149c-.424.07-.764.383-.929.78-.165.398-.143.854.107 1.204l.527.738c.32.45.27.1.06-.12l-.773.773a1.125 1.125 0 0 1-1.45.12l-.737-.527c-.35-.25-.806-.272-1.204-.107-.397.165-.71.505-.78.93l-.15.894c-.09.542-.56.94-1.11.94h-1.094c-.55 0-1.019-.398-1.11-.94l-.148-.894c-.071-.424-.384-.764-.781-.93-.398-.164-.854-.142-1.204.108l-.738.527a1.125 1.125 0 0 1-1.45-.12l-.773-.774a1.125 1.125 0 0 1-.12-1.45l.527-.737c.25-.35.272-.806.108-1.204-.165-.397-.506-.71-.93-.78l-.894-.15c-.542-.09-.94-.56-.94-1.11v-1.094c0-.55.398-1.02.94-1.11l.894-.149c.424-.07.765-.383.93-.78.165-.398.143-.854-.108-1.205l-.527-.737a1.125 1.125 0 0 1 .12-1.45l.773-.773a1.125 1.125 0 0 1 1.45-.12l.737.527c.35.25.807.272 1.204.107.397-.165.71-.505.781-.929l.149-.894Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                </svg>
            </a>
        </div>
    </div>
</aside>
