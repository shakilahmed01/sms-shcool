<div
    x-data="{
        search: '',
        activeCategory: 'All',
        selectedIndex: 0,
        items: [
            @if (Auth::user()->hasAnyRole(['super_admin', 'admin']))
                { title: 'New Admission Application', category: 'Admissions', url: '{{ route('admin.admissions.create') }}', keywords: 'admission apply register student new' },
                { title: 'Admissions List & Reviews', category: 'Admissions', url: '{{ route('admin.admissions.index') }}', keywords: 'admissions pending approve review' },
                { title: 'Enroll Student to Class', category: 'People', url: '{{ route('admin.enrollments.create') }}', keywords: 'enroll roll section class student' },
                { title: 'Students Directory', category: 'People', url: '{{ route('admin.students.index') }}', keywords: 'students list profile people' },
                { title: 'Teachers Directory', category: 'People', url: '{{ route('admin.teachers.index') }}', keywords: 'teachers staff faculty people' },
                { title: 'Parents & Guardians', category: 'People', url: '{{ route('admin.parents.index') }}', keywords: 'parents guardians families' },
                { title: 'Academic Sessions', category: 'Academic', url: '{{ route('admin.academic-sessions.index') }}', keywords: 'session year semester term' },
                { title: 'Classes & Standards', category: 'Academic', url: '{{ route('admin.classes.index') }}', keywords: 'classes grades standards' },
                { title: 'Class Sections', category: 'Academic', url: '{{ route('admin.class-sections.index') }}', keywords: 'sections capacity rooms' },
                { title: 'Subjects & Curriculum', category: 'Academic', url: '{{ route('admin.subjects.index') }}', keywords: 'subjects courses curriculum' },
                { title: 'Class Subjects Setup', category: 'Academic', url: '{{ route('admin.class-subjects.index') }}', keywords: 'class subjects allocation' },
                { title: 'School Settings & Logo', category: 'Settings', url: '{{ route('admin.settings.edit') }}', keywords: 'settings config school branding logo email' },
            @endif

            @if (Auth::user()->can('attendance.mark'))
                { title: 'Mark Daily Attendance', category: 'Attendance', url: '{{ route('admin.attendance.create') }}', keywords: 'attendance roll call present absent late mark' },
            @endif
            @if (Auth::user()->canAny(['attendance.view', 'attendance.report']))
                { title: 'Attendance by Date', category: 'Attendance', url: '{{ route('admin.attendance.index') }}', keywords: 'attendance view records date' },
                { title: 'Attendance Daily Report', category: 'Attendance', url: '{{ route('admin.attendance.reports.daily') }}', keywords: 'daily attendance report stats' },
            @endif

            @if (Auth::user()->can('payments.collect'))
                { title: 'Collect Fee Payment', category: 'Finance', url: '{{ route('admin.payments.create') }}', keywords: 'payment fee collect pay cash invoice receipt' },
            @endif
            @if (Auth::user()->canAny(['fees.view', 'fees.manage']))
                { title: 'Invoices & Dues', category: 'Finance', url: '{{ route('admin.invoices.index') }}', keywords: 'invoices bill unpaid due fees' },
                { title: 'Fee Structures', category: 'Finance', url: '{{ route('admin.fee-structures.index') }}', keywords: 'fee structure monthly admission tuition' },
                { title: 'Payment History', category: 'Finance', url: '{{ route('admin.payments.index') }}', keywords: 'payments history transactions receipts' },
            @endif

            @if (Auth::user()->canAny(['timetable.view', 'timetable.manage']))
                { title: 'Class Timetable', category: 'Academic', url: '{{ route('admin.timetables.index') }}', keywords: 'timetable routine class periods' },
            @endif

            @if (Auth::user()->canAny(['exams.view', 'exams.manage']))
                { title: 'Exams & Schedules', category: 'Exams', url: '{{ route('admin.exams.index') }}', keywords: 'exams tests schedules dates' },
                { title: 'Exam Results & Marksheets', category: 'Exams', url: '{{ route('admin.results.index') }}', keywords: 'results marks grades publish report card' },
                { title: 'Grade Scales', category: 'Exams', url: '{{ route('admin.grades.index') }}', keywords: 'grades a+ pass fail scale' },
            @endif

            @if (Auth::user()->can('notices.manage'))
                { title: 'Create School Notice', category: 'Notices', url: '{{ route('admin.notices.create') }}', keywords: 'notice announcement publish broadcast alert' },
            @endif
            { title: 'Notice Board', category: 'Notices', url: '{{ route('notices.index') }}', keywords: 'notices bulletin board updates' },

            @if (Auth::user()->can('reports.view'))
                { title: 'Reports Hub', category: 'Reports', url: '{{ route('admin.reports.index') }}', keywords: 'reports export excel pdf analytics' },
                { title: 'Student List Export', category: 'Reports', url: '{{ route('admin.reports.students') }}', keywords: 'student list export excel download' },
                { title: 'Fee Defaulters Report', category: 'Reports', url: '{{ route('admin.reports.fee-defaulters') }}', keywords: 'defaulters overdue unpaid dues' },
            @endif

            { title: 'My Profile & Account', category: 'Settings', url: '{{ route('profile.edit') }}', keywords: 'profile password account email settings' }
        ],
        categories() {
            const set = new Set(this.items.map(i => i.category));
            return ['All', ...Array.from(set)];
        },
        get filtered() {
            let list = this.items;
            if (this.activeCategory !== 'All') {
                list = list.filter(i => i.category === this.activeCategory);
            }
            if (this.search.trim()) {
                const q = this.search.toLowerCase();
                list = list.filter(item => 
                    item.title.toLowerCase().includes(q) || 
                    item.category.toLowerCase().includes(q) || 
                    item.keywords.toLowerCase().includes(q)
                );
            }
            return list;
        },
        selectNext() {
            if (this.filtered.length === 0) return;
            this.selectedIndex = (this.selectedIndex + 1) % this.filtered.length;
        },
        selectPrev() {
            if (this.filtered.length === 0) return;
            this.selectedIndex = (this.selectedIndex - 1 + this.filtered.length) % this.filtered.length;
        },
        executeSelected() {
            const target = this.filtered[this.selectedIndex];
            if (target) {
                window.location.href = target.url;
            }
        }
    }"
    x-show="commandPaletteOpen"
    x-cloak
    style="display: none;"
    @keydown.window.ctrl.k.prevent="commandPaletteOpen = !commandPaletteOpen"
    @keydown.window.cmd.k.prevent="commandPaletteOpen = !commandPaletteOpen"
    @keydown.escape.window="commandPaletteOpen = false"
    @keydown.arrow-down.prevent="selectNext()"
    @keydown.arrow-up.prevent="selectPrev()"
    @keydown.enter.prevent="executeSelected()"
    class="relative z-50"
    role="dialog"
    aria-modal="true"
>
    <!-- Simple Dim Backdrop -->
    <div
        x-show="commandPaletteOpen"
        x-transition:enter="ease-out duration-150"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="ease-in duration-100"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs transition-opacity"
        @click="commandPaletteOpen = false"
    ></div>

    <div class="fixed inset-0 z-10 overflow-y-auto p-3 sm:p-6 md:p-20">
        <div
            x-show="commandPaletteOpen"
            x-transition:enter="ease-out duration-150"
            x-transition:enter-start="opacity-0 scale-98"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="ease-in duration-100"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-98"
            class="mx-auto max-w-2xl transform divide-y divide-slate-100 overflow-hidden rounded-xl bg-white shadow-2xl ring-1 ring-slate-900/10 transition-all"
        >
            <!-- Search Header -->
            <div class="relative flex items-center px-4 py-3 sm:px-5">
                <svg class="h-4 w-4 text-slate-400 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
                <input
                    x-ref="commandInput"
                    x-model="search"
                    @input="selectedIndex = 0"
                    x-effect="if (commandPaletteOpen) { $nextTick(() => $refs.commandInput.focus()); selectedIndex = 0; }"
                    type="text"
                    class="h-10 w-full border-0 bg-transparent pl-3 pr-4 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-0"
                    placeholder="{{ __('Type a command or search...') }}"
                />
                <button
                    @click="commandPaletteOpen = false"
                    type="button"
                    class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-600 transition"
                    aria-label="{{ __('Close search') }}"
                >
                    <svg class="h-4 w-4 sm:hidden" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    <kbd class="hidden sm:inline-block rounded border border-slate-200 bg-slate-50 px-1.5 py-0.5 text-[10px] font-semibold text-slate-400">ESC</kbd>
                </button>
            </div>

            <!-- Category Pills Bar -->
            <div class="flex items-center gap-1.5 overflow-x-auto px-4 py-2 bg-slate-50 border-b border-slate-100">
                <template x-for="cat in categories()" :key="cat">
                    <button
                        type="button"
                        @click="activeCategory = cat; selectedIndex = 0"
                        class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium transition"
                        :class="activeCategory === cat ? 'bg-slate-900 text-white shadow-2xs font-semibold' : 'text-slate-600 hover:bg-slate-200/70 hover:text-slate-900'"
                        x-text="cat"
                    ></button>
                </template>
            </div>

            <!-- Results List -->
            <div class="max-h-80 overflow-y-auto p-2">
                <template x-for="(item, idx) in filtered" :key="idx">
                    <a
                        :href="item.url"
                        @mouseenter="selectedIndex = idx"
                        class="group flex items-center justify-between rounded-lg px-3 py-2 text-sm transition"
                        :class="idx === selectedIndex ? 'bg-slate-100 text-slate-900' : 'text-slate-700 hover:bg-slate-50'"
                    >
                        <div class="flex items-center gap-3">
                            <div
                                class="flex h-7 w-7 items-center justify-center rounded-md transition"
                                :class="idx === selectedIndex ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-500'"
                            >
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                </svg>
                            </div>
                            <div>
                                <div class="font-medium text-slate-900 text-xs sm:text-sm" x-text="item.title"></div>
                                <div class="text-[11px] text-slate-400" x-text="item.category"></div>
                            </div>
                        </div>
                        <div
                            class="text-xs flex items-center gap-1 font-medium transition"
                            :class="idx === selectedIndex ? 'text-slate-900 opacity-100' : 'text-slate-400 opacity-0 group-hover:opacity-100'"
                        >
                            <span>{{ __('Open') }}</span>
                            <span>&rarr;</span>
                        </div>
                    </a>
                </template>

                <div x-show="filtered.length === 0" class="py-12 text-center text-xs text-slate-400">
                    {{ __('No matching commands found.') }}
                </div>
            </div>

            <!-- Footer Hints -->
            <div class="flex items-center justify-between bg-slate-50 px-4 py-2 text-[11px] text-slate-500">
                <div class="flex items-center gap-3">
                    <span><kbd class="rounded border border-slate-200 bg-white px-1.5 py-0.5 text-[10px] font-semibold text-slate-500 shadow-2xs">&uarr;</kbd> <kbd class="rounded border border-slate-200 bg-white px-1.5 py-0.5 text-[10px] font-semibold text-slate-500 shadow-2xs">&darr;</kbd> {{ __('Navigate') }}</span>
                    <span><kbd class="rounded border border-slate-200 bg-white px-1.5 py-0.5 text-[10px] font-semibold text-slate-500 shadow-2xs">&crarr;</kbd> {{ __('Select') }}</span>
                </div>
                <div class="text-slate-400">
                    {{ __('Actions & Navigation') }}
                </div>
            </div>
        </div>
    </div>
</div>
