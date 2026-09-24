@php
    try {
        $school = \Illuminate\Support\Facades\Schema::hasTable('school_settings')
            ? \App\Models\SchoolSetting::current()
            : null;
        $session = \Illuminate\Support\Facades\Schema::hasTable('academic_sessions')
            ? \App\Models\AcademicSession::where('is_current', true)->first()
            : null;
    } catch (\Throwable $e) {
        $school = null;
        $session = null;
    }
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $school?->name ?? config('app.name', 'School Management System') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-slate-900 bg-slate-50 selection:bg-slate-900 selection:text-white">
        <!-- Top Navigation -->
        <header x-data="{ mobileMenuOpen: false }" class="sticky top-0 z-30 border-b border-slate-200 bg-white/95 backdrop-blur-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                    @if (! empty($school?->logo))
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-slate-50 p-1 border border-slate-200">
                            <img
                                src="{{ $school?->logo_url ?? Storage::url($school->logo) }}"
                                alt="{{ $school?->name ?? config('app.name') }}"
                                class="h-7 w-7 rounded object-contain"
                            >
                        </div>
                    @else
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-slate-900 text-white shadow-xs">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342" />
                            </svg>
                        </div>
                    @endif
                    <div class="min-w-0">
                        <span class="block text-sm font-bold text-slate-900 leading-tight truncate max-w-[140px] sm:max-w-none">{{ $school?->name ?? config('app.name') }}</span>
                        <span class="block text-[11px] text-slate-500 font-medium">Academic Portal</span>
                    </div>
                </a>

                <nav class="hidden md:flex items-center gap-6 text-xs font-semibold text-slate-600">
                    <a href="#features" class="hover:text-slate-900 transition">{{ __('Features') }}</a>
                    <a href="#portals" class="hover:text-slate-900 transition">{{ __('Portals') }}</a>
                    <a href="#academic" class="hover:text-slate-900 transition">{{ __('Academic') }}</a>
                    @if (Route::has('notices.index'))
                        <a href="{{ route('notices.index') }}" class="hover:text-slate-900 transition">{{ __('Notice Board') }}</a>
                    @endif
                </nav>

                <div class="flex items-center gap-2 sm:gap-3">
                    @auth
                        <a
                            href="{{ route('dashboard') }}"
                            class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-slate-900 px-3 sm:px-4 py-2 text-xs font-semibold text-white shadow-xs hover:bg-slate-800 transition"
                        >
                            <span class="hidden sm:inline">{{ __('Go to Dashboard') }}</span>
                            <span class="sm:hidden">{{ __('Dashboard') }}</span>
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                            </svg>
                        </a>
                    @else
                        <a
                            href="{{ route('login') }}"
                            class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-slate-900 px-3 sm:px-4 py-2 text-xs font-semibold text-white shadow-xs hover:bg-slate-800 transition"
                        >
                            <span class="hidden sm:inline">{{ __('Sign In to Portal') }}</span>
                            <span class="sm:hidden">{{ __('Sign In') }}</span>
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                            </svg>
                        </a>
                    @endauth

                    <!-- Mobile Menu Hamburger -->
                    <button
                        type="button"
                        @click="mobileMenuOpen = !mobileMenuOpen"
                        class="md:hidden flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition"
                        aria-label="{{ __('Toggle navigation menu') }}"
                    >
                        <svg x-show="!mobileMenuOpen" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                        <svg x-show="mobileMenuOpen" x-cloak class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Dropdown Navigation -->
            <div
                x-show="mobileMenuOpen"
                x-cloak
                x-transition:enter="transition ease-out duration-150"
                x-transition:enter-start="opacity-0 -translate-y-2"
                x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-100"
                x-transition:leave-start="opacity-100 translate-y-0"
                x-transition:leave-end="opacity-0 -translate-y-2"
                class="md:hidden border-t border-slate-200 bg-white px-4 py-3 space-y-1 shadow-lg"
            >
                <a @click="mobileMenuOpen = false" href="#features" class="block rounded-lg px-3 py-2 text-sm font-semibold text-slate-800 hover:bg-slate-50 transition">{{ __('Features') }}</a>
                <a @click="mobileMenuOpen = false" href="#portals" class="block rounded-lg px-3 py-2 text-sm font-semibold text-slate-800 hover:bg-slate-50 transition">{{ __('Portals') }}</a>
                <a @click="mobileMenuOpen = false" href="#academic" class="block rounded-lg px-3 py-2 text-sm font-semibold text-slate-800 hover:bg-slate-50 transition">{{ __('Academic') }}</a>
                @if (Route::has('notices.index'))
                    <a @click="mobileMenuOpen = false" href="{{ route('notices.index') }}" class="block rounded-lg px-3 py-2 text-sm font-semibold text-slate-800 hover:bg-slate-50 transition">{{ __('Notice Board') }}</a>
                @endif
            </div>
        </header>

        <!-- Hero Section -->
        <section class="py-16 sm:py-24 border-b border-slate-200 bg-white">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                @if ($session)
                    <div class="inline-flex items-center gap-2 rounded-md border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-medium text-slate-700 mb-6">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                        <span>{{ __('Active Academic Session: ') }} {{ $session->name }}</span>
                    </div>
                @endif

                <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-slate-900 leading-tight">
                    {{ __('School Administration & Academic Management') }}
                </h1>
                <p class="mt-4 text-sm sm:text-base text-slate-600 max-w-2xl mx-auto leading-relaxed">
                    {{ __('A unified institutional platform connecting administrators, faculty, students, and guardians. Manage admissions, record daily attendance, automate fee billing, and schedule examinations.') }}
                </p>

                <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="sms-btn-primary py-2.5 px-5 text-sm">
                            <span>{{ __('Open Dashboard') }}</span>
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                            </svg>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="sms-btn-primary py-2.5 px-5 text-sm">
                            <span>{{ __('Access Portal') }}</span>
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                            </svg>
                        </a>
                    @endauth

                    @if (Route::has('notices.index'))
                        <a href="{{ route('notices.index') }}" class="sms-btn-secondary py-2.5 px-5 text-sm">
                            <svg class="h-4 w-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                            </svg>
                            <span>{{ __('Notice Board') }}</span>
                        </a>
                    @endif
                </div>

                <!-- Snapshot Row -->
                <div class="mt-12 grid grid-cols-2 gap-4 sm:grid-cols-4 max-w-3xl mx-auto text-left">
                    <div class="rounded-xl border border-slate-200 bg-slate-50/60 p-4">
                        <div class="text-xs font-medium text-slate-500">{{ __('Admissions') }}</div>
                        <div class="mt-1 text-lg font-bold text-slate-900">{{ __('Digital Portal') }}</div>
                        <div class="mt-0.5 text-xs text-slate-400">{{ __('Application to enrollment') }}</div>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-slate-50/60 p-4">
                        <div class="text-xs font-medium text-slate-500">{{ __('Attendance') }}</div>
                        <div class="mt-1 text-lg font-bold text-slate-900">{{ __('Daily Roll Call') }}</div>
                        <div class="mt-0.5 text-xs text-slate-400">{{ __('Class and section tracking') }}</div>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-slate-50/60 p-4">
                        <div class="text-xs font-medium text-slate-500">{{ __('Finance') }}</div>
                        <div class="mt-1 text-lg font-bold text-slate-900">{{ __('Invoicing & Dues') }}</div>
                        <div class="mt-0.5 text-xs text-slate-400">{{ __('Receipts and collection logs') }}</div>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-slate-50/60 p-4">
                        <div class="text-xs font-medium text-slate-500">{{ __('Exams') }}</div>
                        <div class="mt-1 text-lg font-bold text-slate-900">{{ __('Grade & Results') }}</div>
                        <div class="mt-0.5 text-xs text-slate-400">{{ __('Marksheets & GPA scales') }}</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Core Modules Grid -->
        <section id="features" class="py-16 sm:py-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">{{ __('System Features') }}</span>
                <h2 class="mt-2 text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                    {{ __('Complete Institutional Modules') }}
                </h2>
                <p class="mt-2 text-sm text-slate-500">
                    {{ __('Built specifically to handle the everyday operations of modern primary and secondary institutions.') }}
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Module 1 -->
                <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-slate-100 text-slate-800 mb-4">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-900">{{ __('Admissions & Student Records') }}</h3>
                    <p class="mt-2 text-xs text-slate-500 leading-relaxed">
                        {{ __('Digital application review, verification, enrollment into academic sessions, roll assignment, and linked guardian relationships.') }}
                    </p>
                </div>

                <!-- Module 2 -->
                <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-slate-100 text-slate-800 mb-4">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008ZM12 15h.008v.008H12V15Zm0 2.25h.008v.008H12v-.008ZM9.75 15h.008v.008H9.75V15Zm0 2.25h.008v.008H9.75v-.008ZM7.5 15h.008v.008H7.5V15Zm0 2.25h.008v.008H7.5v-.008Zm6.75-4.5h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V15Zm0 2.25h.008v.008h-.008v-.008Zm2.25-4.5h.008v.008H16.5v-.008Zm0 2.25h.008v.008H16.5V15Z" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-900">{{ __('Attendance Management') }}</h3>
                    <p class="mt-2 text-xs text-slate-500 leading-relaxed">
                        {{ __('Single-click daily roll calls by teachers, status classification (Present, Late, Absent, Excused), and monthly exportable registers.') }}
                    </p>
                </div>

                <!-- Module 3 -->
                <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-slate-100 text-slate-800 mb-4">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-900">{{ __('Curriculum & Timetables') }}</h3>
                    <p class="mt-2 text-xs text-slate-500 leading-relaxed">
                        {{ __('Structured periods, subject allocation, day-of-week routines, teacher assignment, and room management across class standards.') }}
                    </p>
                </div>

                <!-- Module 4 -->
                <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-slate-100 text-slate-800 mb-4">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-900">{{ __('Fee Structures & Invoicing') }}</h3>
                    <p class="mt-2 text-xs text-slate-500 leading-relaxed">
                        {{ __('Configurable fee types (tuition, lab, admission), batch invoice generation, instant payment collection, and defaulter tracking.') }}
                    </p>
                </div>

                <!-- Module 5 -->
                <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-slate-100 text-slate-800 mb-4">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-900">{{ __('Exams, Marks & GPA Scales') }}</h3>
                    <p class="mt-2 text-xs text-slate-500 leading-relaxed">
                        {{ __('Assessment schedules, teacher marks entry with pass/fail marks, custom letter grade criteria, and published report cards.') }}
                    </p>
                </div>

                <!-- Module 6 -->
                <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-slate-100 text-slate-800 mb-4">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-900">{{ __('Notice Board & Announcements') }}</h3>
                    <p class="mt-2 text-xs text-slate-500 leading-relaxed">
                        {{ __('Role-targeted communication channel with class filters, draft/publish lifecycle, and immediate dashboard dissemination.') }}
                    </p>
                </div>
            </div>
        </section>

        <!-- Portals Overview -->
        <section id="portals" class="py-16 border-t border-slate-200 bg-slate-50/70">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-10">
                    <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">{{ __('Role-Based Portals') }}</span>
                    <h2 class="mt-2 text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                        {{ __('Tailored for Every Stakeholder') }}
                    </h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
                    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
                        <span class="text-[11px] font-semibold text-slate-500 uppercase">{{ __('Portal') }}</span>
                        <h4 class="mt-1 text-base font-bold text-slate-900">{{ __('Administrators') }}</h4>
                        <p class="mt-2 text-xs text-slate-500 leading-relaxed">
                            {{ __('Global configuration, institutional statistics, staff onboarding, academic years, and system logs.') }}
                        </p>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
                        <span class="text-[11px] font-semibold text-slate-500 uppercase">{{ __('Portal') }}</span>
                        <h4 class="mt-1 text-base font-bold text-slate-900">{{ __('Faculty & Teachers') }}</h4>
                        <p class="mt-2 text-xs text-slate-500 leading-relaxed">
                            {{ __('Class timetables, student attendance registers, curriculum milestones, and examination mark entries.') }}
                        </p>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
                        <span class="text-[11px] font-semibold text-slate-500 uppercase">{{ __('Portal') }}</span>
                        <h4 class="mt-1 text-base font-bold text-slate-900">{{ __('Accountants & Bursars') }}</h4>
                        <p class="mt-2 text-xs text-slate-500 leading-relaxed">
                            {{ __('Fee collection, student invoice registers, overdue accounts, collection summaries, and receipt printing.') }}
                        </p>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
                        <span class="text-[11px] font-semibold text-slate-500 uppercase">{{ __('Portal') }}</span>
                        <h4 class="mt-1 text-base font-bold text-slate-900">{{ __('Students & Parents') }}</h4>
                        <p class="mt-2 text-xs text-slate-500 leading-relaxed">
                            {{ __('Attendance records, academic schedules, published exam report cards, fee invoices, and notices.') }}
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="border-t border-slate-200 bg-white py-12 text-sm text-slate-500">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-6">
                <div>
                    <div class="font-bold text-slate-900 text-base">{{ $school?->name ?? config('app.name') }}</div>
                    <div class="text-xs text-slate-500 mt-1">
                        @if ($school?->address)
                            <span>{{ $school->address }}</span>
                        @endif
                        @if ($school?->phone)
                            <span>&bull; {{ $school->phone }}</span>
                        @endif
                        @if ($school?->email)
                            <span>&bull; {{ $school->email }}</span>
                        @endif
                    </div>
                </div>

                <div class="flex items-center gap-4 text-xs font-semibold text-slate-600">
                    <a href="{{ route('login') }}" class="hover:text-slate-900">{{ __('Sign In') }}</a>
                    @if (Route::has('notices.index'))
                        <span>&bull;</span>
                        <a href="{{ route('notices.index') }}" class="hover:text-slate-900">{{ __('Notice Board') }}</a>
                    @endif
                </div>
            </div>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6 pt-6 border-t border-slate-100 text-xs text-slate-400 text-center md:text-left">
                &copy; {{ date('Y') }} {{ $school->name ?? config('app.name') }}. {{ __('All rights reserved.') }}
            </div>
        </footer>
    </body>
</html>
