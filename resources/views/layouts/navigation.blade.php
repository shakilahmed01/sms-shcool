<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    @if (Auth::user()->hasAnyRole(['super_admin', 'admin']) && Auth::user()->can('academic.view'))
                        <div class="hidden sm:flex sm:items-center">
                            <x-dropdown align="left" width="48">
                                <x-slot name="trigger">
                                    <button class="inline-flex items-center h-16 px-1 pt-1 border-b-2 {{ request()->routeIs('admin.academic-sessions.*', 'admin.classes.*', 'admin.sections.*', 'admin.subjects.*', 'admin.class-sections.*', 'admin.class-subjects.*') ? 'border-indigo-400 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} text-sm font-medium leading-5 focus:outline-none transition duration-150 ease-in-out">
                                        {{ __('Academic') }}
                                        <svg class="ms-1 fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                </x-slot>
                                <x-slot name="content">
                                    <x-dropdown-link :href="route('admin.academic-sessions.index')">{{ __('Sessions') }}</x-dropdown-link>
                                    <x-dropdown-link :href="route('admin.classes.index')">{{ __('Classes') }}</x-dropdown-link>
                                    <x-dropdown-link :href="route('admin.sections.index')">{{ __('Sections') }}</x-dropdown-link>
                                    <x-dropdown-link :href="route('admin.subjects.index')">{{ __('Subjects') }}</x-dropdown-link>
                                    <x-dropdown-link :href="route('admin.class-sections.index')">{{ __('Class Sections') }}</x-dropdown-link>
                                    <x-dropdown-link :href="route('admin.class-subjects.index')">{{ __('Class Subjects') }}</x-dropdown-link>
                                </x-slot>
                            </x-dropdown>
                        </div>
                    @endif

                    @if (Auth::user()->hasAnyRole(['super_admin', 'admin']) && Auth::user()->canAny(['teachers.view', 'students.view', 'parents.view']))
                        <div class="hidden sm:flex sm:items-center">
                            <x-dropdown align="left" width="48">
                                <x-slot name="trigger">
                                    <button class="inline-flex items-center h-16 px-1 pt-1 border-b-2 {{ request()->routeIs('admin.teachers.*', 'admin.students.*', 'admin.parents.*', 'admin.enrollments.*') ? 'border-indigo-400 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} text-sm font-medium leading-5 focus:outline-none transition duration-150 ease-in-out">
                                        {{ __('People') }}
                                        <svg class="ms-1 fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                </x-slot>
                                <x-slot name="content">
                                    @can('teachers.view')
                                        <x-dropdown-link :href="route('admin.teachers.index')">{{ __('Teachers') }}</x-dropdown-link>
                                    @endcan
                                    @can('students.view')
                                        <x-dropdown-link :href="route('admin.students.index')">{{ __('Students') }}</x-dropdown-link>
                                        <x-dropdown-link :href="route('admin.enrollments.index')">{{ __('Enrollments') }}</x-dropdown-link>
                                    @endcan
                                    @can('parents.view')
                                        <x-dropdown-link :href="route('admin.parents.index')">{{ __('Parents') }}</x-dropdown-link>
                                    @endcan
                                </x-slot>
                            </x-dropdown>
                        </div>
                    @endif

                    @if (Auth::user()->canAny(['attendance.view', 'attendance.mark', 'attendance.report']))
                        <div class="hidden sm:flex sm:items-center">
                            <x-dropdown align="left" width="48">
                                <x-slot name="trigger">
                                    <button class="inline-flex items-center h-16 px-1 pt-1 border-b-2 {{ request()->routeIs('admin.attendance.*') ? 'border-indigo-400 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} text-sm font-medium leading-5 focus:outline-none transition duration-150 ease-in-out">
                                        {{ __('Attendance') }}
                                        <svg class="ms-1 fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                </x-slot>
                                <x-slot name="content">
                                    @canany(['attendance.view', 'attendance.report'])
                                        <x-dropdown-link :href="route('admin.attendance.index')">{{ __('Today / By Date') }}</x-dropdown-link>
                                    @endcanany
                                    @can('attendance.mark')
                                        <x-dropdown-link :href="route('admin.attendance.create')">{{ __('Mark Attendance') }}</x-dropdown-link>
                                    @endcan
                                    @can('attendance.report')
                                        <x-dropdown-link :href="route('admin.attendance.reports.daily')">{{ __('Daily Report') }}</x-dropdown-link>
                                        <x-dropdown-link :href="route('admin.attendance.reports.monthly')">{{ __('Monthly Report') }}</x-dropdown-link>
                                        <x-dropdown-link :href="route('admin.attendance.reports.student')">{{ __('Student Report') }}</x-dropdown-link>
                                    @endcan
                                </x-slot>
                            </x-dropdown>
                        </div>
                    @endif

                    @if (Auth::user()->canAny(['timetable.view', 'timetable.manage']))
                        <div class="hidden sm:flex sm:items-center">
                            <x-dropdown align="left" width="48">
                                <x-slot name="trigger">
                                    <button class="inline-flex items-center h-16 px-1 pt-1 border-b-2 {{ request()->routeIs('admin.timetables.*', 'admin.periods.*') ? 'border-indigo-400 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} text-sm font-medium leading-5 focus:outline-none transition duration-150 ease-in-out">
                                        {{ __('Timetable') }}
                                        <svg class="ms-1 fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                </x-slot>
                                <x-slot name="content">
                                    <x-dropdown-link :href="route('admin.timetables.index')">{{ __('Class Timetable') }}</x-dropdown-link>
                                    @can('timetable.manage')
                                        <x-dropdown-link :href="route('admin.periods.index')">{{ __('Periods') }}</x-dropdown-link>
                                        <x-dropdown-link :href="route('admin.timetables.create')">{{ __('Add Entry') }}</x-dropdown-link>
                                    @endcan
                                </x-slot>
                            </x-dropdown>
                        </div>
                    @endif

                    @if (Auth::user()->canAny(['exams.view', 'exams.manage', 'results.view', 'results.enter', 'results.publish']))
                        <div class="hidden sm:flex sm:items-center">
                            <x-dropdown align="left" width="48">
                                <x-slot name="trigger">
                                    <button class="inline-flex items-center h-16 px-1 pt-1 border-b-2 {{ request()->routeIs('admin.exams.*', 'admin.results.*', 'admin.grades.*') ? 'border-indigo-400 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} text-sm font-medium leading-5 focus:outline-none transition duration-150 ease-in-out">
                                        {{ __('Exams') }}
                                        <svg class="ms-1 fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                </x-slot>
                                <x-slot name="content">
                                    @canany(['exams.view', 'exams.manage'])
                                        <x-dropdown-link :href="route('admin.exams.index')">{{ __('Exams') }}</x-dropdown-link>
                                    @endcanany
                                    @canany(['results.view', 'results.enter', 'results.publish'])
                                        <x-dropdown-link :href="route('admin.results.index')">{{ __('Results') }}</x-dropdown-link>
                                    @endcanany
                                    @can('exams.manage')
                                        <x-dropdown-link :href="route('admin.grades.index')">{{ __('Grade Scale') }}</x-dropdown-link>
                                    @endcan
                                </x-slot>
                            </x-dropdown>
                        </div>
                    @endif

                    @if (Auth::user()->canAny(['fees.view', 'fees.manage', 'payments.view', 'payments.collect']) && Auth::user()->hasAnyRole(['super_admin', 'admin', 'accountant']))
                        <div class="hidden sm:flex sm:items-center">
                            <x-dropdown align="left" width="48">
                                <x-slot name="trigger">
                                    <button class="inline-flex items-center h-16 px-1 pt-1 border-b-2 {{ request()->routeIs('admin.fee-types.*', 'admin.fee-structures.*', 'admin.invoices.*', 'admin.payments.*') ? 'border-indigo-400 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} text-sm font-medium leading-5 focus:outline-none transition duration-150 ease-in-out">
                                        {{ __('Fees') }}
                                        <svg class="ms-1 fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                </x-slot>
                                <x-slot name="content">
                                    @canany(['fees.view', 'fees.manage'])
                                        <x-dropdown-link :href="route('admin.fee-types.index')">{{ __('Fee Types') }}</x-dropdown-link>
                                        <x-dropdown-link :href="route('admin.fee-structures.index')">{{ __('Fee Structures') }}</x-dropdown-link>
                                        <x-dropdown-link :href="route('admin.invoices.index')">{{ __('Invoices') }}</x-dropdown-link>
                                    @endcanany
                                    @canany(['payments.view', 'payments.collect'])
                                        <x-dropdown-link :href="route('admin.payments.index')">{{ __('Payments') }}</x-dropdown-link>
                                    @endcanany
                                    @can('fees.manage')
                                        <x-dropdown-link :href="route('admin.invoices.create')">{{ __('Generate Invoices') }}</x-dropdown-link>
                                    @endcan
                                    @can('payments.collect')
                                        <x-dropdown-link :href="route('admin.payments.create')">{{ __('Collect Payment') }}</x-dropdown-link>
                                    @endcan
                                </x-slot>
                            </x-dropdown>
                        </div>
                    @endif

                    @if (Auth::user()->canAny(['notices.view', 'notices.manage']))
                        <div class="hidden sm:flex sm:items-center">
                            <x-dropdown align="left" width="48">
                                <x-slot name="trigger">
                                    <button class="inline-flex items-center h-16 px-1 pt-1 border-b-2 {{ request()->routeIs('notices.*', 'admin.notices.*') ? 'border-indigo-400 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} text-sm font-medium leading-5 focus:outline-none transition duration-150 ease-in-out">
                                        {{ __('Notices') }}
                                        <svg class="ms-1 fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                </x-slot>
                                <x-slot name="content">
                                    <x-dropdown-link :href="route('notices.index')">{{ __('Notice Board') }}</x-dropdown-link>
                                    @can('notices.manage')
                                        <x-dropdown-link :href="route('admin.notices.index')">{{ __('Manage Notices') }}</x-dropdown-link>
                                        <x-dropdown-link :href="route('admin.notices.create')">{{ __('New Notice') }}</x-dropdown-link>
                                    @endcan
                                </x-slot>
                            </x-dropdown>
                        </div>
                    @endif

                    @if (Auth::user()->hasAnyRole(['super_admin', 'admin']) && Auth::user()->can('admissions.view'))
                        <x-nav-link :href="route('admin.admissions.index')" :active="request()->routeIs('admin.admissions.*')">
                            {{ __('Admissions') }}
                        </x-nav-link>
                    @endif

                    @can('reports.view')
                        <div class="hidden sm:flex sm:items-center">
                            <x-dropdown align="left" width="48">
                                <x-slot name="trigger">
                                    <button class="inline-flex items-center h-16 px-1 pt-1 border-b-2 {{ request()->routeIs('admin.reports.*') ? 'border-indigo-400 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} text-sm font-medium leading-5 focus:outline-none transition duration-150 ease-in-out">
                                        {{ __('Reports') }}
                                        <svg class="ms-1 fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                </x-slot>
                                <x-slot name="content">
                                    <x-dropdown-link :href="route('admin.reports.index')">{{ __('All Reports') }}</x-dropdown-link>
                                    <x-dropdown-link :href="route('admin.reports.students')">{{ __('Student List') }}</x-dropdown-link>
                                    <x-dropdown-link :href="route('admin.reports.attendance-register')">{{ __('Attendance Register') }}</x-dropdown-link>
                                    <x-dropdown-link :href="route('admin.reports.fee-collection')">{{ __('Fee Collection') }}</x-dropdown-link>
                                    <x-dropdown-link :href="route('admin.reports.fee-defaulters')">{{ __('Fee Defaulters') }}</x-dropdown-link>
                                    <x-dropdown-link :href="route('admin.reports.marksheets')">{{ __('Marksheets') }}</x-dropdown-link>
                                    <x-dropdown-link :href="route('admin.reports.admissions')">{{ __('Admission Register') }}</x-dropdown-link>
                                </x-slot>
                            </x-dropdown>
                        </div>
                    @endcan

                    @if (Auth::user()->hasAnyRole(['super_admin', 'admin']) && Auth::user()->can('settings.view'))
                        <x-nav-link :href="route('admin.settings.edit')" :active="request()->routeIs('admin.settings.*')">
                            {{ __('School Settings') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            @if (Auth::user()->hasAnyRole(['super_admin', 'admin']) && Auth::user()->can('academic.view'))
                <x-responsive-nav-link :href="route('admin.academic-sessions.index')" :active="request()->routeIs('admin.academic-sessions.*')">
                    {{ __('Sessions') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.classes.index')" :active="request()->routeIs('admin.classes.*')">
                    {{ __('Classes') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.sections.index')" :active="request()->routeIs('admin.sections.*')">
                    {{ __('Sections') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.subjects.index')" :active="request()->routeIs('admin.subjects.*')">
                    {{ __('Subjects') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.class-sections.index')" :active="request()->routeIs('admin.class-sections.*')">
                    {{ __('Class Sections') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.class-subjects.index')" :active="request()->routeIs('admin.class-subjects.*')">
                    {{ __('Class Subjects') }}
                </x-responsive-nav-link>
            @endif

            @if (Auth::user()->hasAnyRole(['super_admin', 'admin']))
                @can('teachers.view')
                    <x-responsive-nav-link :href="route('admin.teachers.index')" :active="request()->routeIs('admin.teachers.*')">
                        {{ __('Teachers') }}
                    </x-responsive-nav-link>
                @endcan
                @can('students.view')
                    <x-responsive-nav-link :href="route('admin.students.index')" :active="request()->routeIs('admin.students.*')">
                        {{ __('Students') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.enrollments.index')" :active="request()->routeIs('admin.enrollments.*')">
                        {{ __('Enrollments') }}
                    </x-responsive-nav-link>
                @endcan
                @can('parents.view')
                    <x-responsive-nav-link :href="route('admin.parents.index')" :active="request()->routeIs('admin.parents.*')">
                        {{ __('Parents') }}
                    </x-responsive-nav-link>
                @endcan
            @endif

            @if (Auth::user()->canAny(['attendance.view', 'attendance.mark', 'attendance.report']))
                @canany(['attendance.view', 'attendance.report'])
                    <x-responsive-nav-link :href="route('admin.attendance.index')" :active="request()->routeIs('admin.attendance.index')">
                        {{ __('Attendance') }}
                    </x-responsive-nav-link>
                @endcanany
                @can('attendance.mark')
                    <x-responsive-nav-link :href="route('admin.attendance.create')" :active="request()->routeIs('admin.attendance.create')">
                        {{ __('Mark Attendance') }}
                    </x-responsive-nav-link>
                @endcan
                @can('attendance.report')
                    <x-responsive-nav-link :href="route('admin.attendance.reports.daily')" :active="request()->routeIs('admin.attendance.reports.*')">
                        {{ __('Attendance Reports') }}
                    </x-responsive-nav-link>
                @endcan
            @endif

            @if (Auth::user()->canAny(['timetable.view', 'timetable.manage']))
                <x-responsive-nav-link :href="route('admin.timetables.index')" :active="request()->routeIs('admin.timetables.*')">
                    {{ __('Timetable') }}
                </x-responsive-nav-link>
                @can('timetable.manage')
                    <x-responsive-nav-link :href="route('admin.periods.index')" :active="request()->routeIs('admin.periods.*')">
                        {{ __('Periods') }}
                    </x-responsive-nav-link>
                @endcan
            @endif

            @if (Auth::user()->canAny(['exams.view', 'exams.manage', 'results.view', 'results.enter', 'results.publish']))
                @canany(['exams.view', 'exams.manage'])
                    <x-responsive-nav-link :href="route('admin.exams.index')" :active="request()->routeIs('admin.exams.*')">
                        {{ __('Exams') }}
                    </x-responsive-nav-link>
                @endcanany
                @canany(['results.view', 'results.enter', 'results.publish'])
                    <x-responsive-nav-link :href="route('admin.results.index')" :active="request()->routeIs('admin.results.*')">
                        {{ __('Results') }}
                    </x-responsive-nav-link>
                @endcanany
            @endif

            @if (Auth::user()->canAny(['fees.view', 'fees.manage', 'payments.view', 'payments.collect']) && Auth::user()->hasAnyRole(['super_admin', 'admin', 'accountant']))
                @canany(['fees.view', 'fees.manage'])
                    <x-responsive-nav-link :href="route('admin.invoices.index')" :active="request()->routeIs('admin.invoices.*', 'admin.fee-types.*', 'admin.fee-structures.*')">
                        {{ __('Fees / Invoices') }}
                    </x-responsive-nav-link>
                @endcanany
                @canany(['payments.view', 'payments.collect'])
                    <x-responsive-nav-link :href="route('admin.payments.index')" :active="request()->routeIs('admin.payments.*')">
                        {{ __('Payments') }}
                    </x-responsive-nav-link>
                @endcanany
            @endif

            @if (Auth::user()->canAny(['notices.view', 'notices.manage']))
                <x-responsive-nav-link :href="route('notices.index')" :active="request()->routeIs('notices.*')">
                    {{ __('Notice Board') }}
                </x-responsive-nav-link>
                @can('notices.manage')
                    <x-responsive-nav-link :href="route('admin.notices.index')" :active="request()->routeIs('admin.notices.*')">
                        {{ __('Manage Notices') }}
                    </x-responsive-nav-link>
                @endcan
            @endif

            @if (Auth::user()->hasAnyRole(['super_admin', 'admin']) && Auth::user()->can('admissions.view'))
                <x-responsive-nav-link :href="route('admin.admissions.index')" :active="request()->routeIs('admin.admissions.*')">
                    {{ __('Admissions') }}
                </x-responsive-nav-link>
            @endif

            @can('reports.view')
                <x-responsive-nav-link :href="route('admin.reports.index')" :active="request()->routeIs('admin.reports.*')">
                    {{ __('Reports') }}
                </x-responsive-nav-link>
            @endcan

            @if (Auth::user()->hasAnyRole(['super_admin', 'admin']) && Auth::user()->can('settings.view'))
                <x-responsive-nav-link :href="route('admin.settings.edit')" :active="request()->routeIs('admin.settings.*')">
                    {{ __('School Settings') }}
                </x-responsive-nav-link>
            @endif
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
