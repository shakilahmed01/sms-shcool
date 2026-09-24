<header class="sticky top-0 z-30 flex h-14 items-center justify-between gap-3 border-b border-slate-200 bg-white px-4 sm:px-6">
    <div class="flex items-center gap-3 min-w-0">
        <button
            type="button"
            class="inline-flex items-center justify-center rounded-lg p-2 text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition lg:hidden min-h-[40px] min-w-[40px]"
            @click="sidebarOpen = !sidebarOpen"
            aria-label="{{ __('Toggle menu') }}"
        >
            <svg class="h-5 w-5" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>

        <div class="hidden sm:block min-w-0">
            <div class="truncate text-sm font-semibold text-slate-900">{{ $school->name ?? config('app.name') }}</div>
            <div class="truncate text-[11px] text-slate-500">{{ __('School Management System') }}</div>
        </div>
    </div>

    <!-- Center Search Trigger -->
    <div class="flex-1 max-w-md mx-2 sm:mx-6">
        <button
            type="button"
            @click="commandPaletteOpen = true"
            class="group flex w-full items-center justify-between rounded-lg border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs text-slate-500 transition hover:border-slate-300 hover:bg-white hover:text-slate-700"
        >
            <div class="flex items-center gap-2">
                <svg class="h-4 w-4 text-slate-400 group-hover:text-slate-600 transition" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
                <span class="truncate hidden sm:inline">{{ __('Search or jump to...') }}</span>
                <span class="truncate sm:hidden text-xs">{{ __('Search...') }}</span>
            </div>
            <div class="flex items-center gap-1">
                <kbd class="hidden sm:inline-flex items-center rounded border border-slate-200 bg-white px-1.5 py-0.5 text-[10px] font-semibold text-slate-400 shadow-2xs">Ctrl+K</kbd>
            </div>
        </button>
    </div>

    <!-- Right Controls -->
    <div class="flex items-center gap-2 sm:gap-3">
        <!-- Quick Action Trigger Button -->
        <button
            type="button"
            @click="commandPaletteOpen = true"
            class="hidden md:inline-flex items-center gap-1.5 rounded-lg bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white shadow-2xs transition hover:bg-slate-800"
            title="{{ __('Quick Actions') }}"
        >
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            <span>{{ __('Quick Action') }}</span>
        </button>

        @if ($currentSession)
            <div class="hidden lg:inline-flex items-center gap-1.5 rounded-md border border-slate-200 bg-slate-50 px-2.5 py-1 text-xs font-medium text-slate-700">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                <span>{{ $currentSession->name }}</span>
            </div>
        @else
            <span class="hidden lg:inline-flex items-center rounded-md bg-amber-50 px-2.5 py-1 text-xs font-medium text-amber-800 border border-amber-200">
                {{ __('No session') }}
            </span>
        @endif

        <!-- Notifications Dropdown -->
        <div class="relative" x-data="{ open: false }" @click.outside="open = false" @close.stop="open = false">
            <button
                @click="open = !open"
                type="button"
                class="relative rounded-lg p-2 text-slate-500 hover:bg-slate-100 hover:text-slate-700 transition"
                aria-label="{{ __('Notifications') }}"
                title="{{ __('Announcements & Notices') }}"
            >
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                </svg>
                @if(isset($recentNotices) && $recentNotices->isNotEmpty())
                    <span class="absolute top-1.5 right-1.5 h-2 w-2 rounded-full bg-rose-500"></span>
                @endif
            </button>

            <div
                x-show="open"
                x-cloak
                x-transition:enter="transition ease-out duration-150"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-100"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                class="absolute right-0 z-50 mt-2 w-80 sm:w-96 max-w-[calc(100vw-2rem)] rounded-xl bg-white border border-slate-200 shadow-xl divide-y divide-slate-100 overflow-hidden"
                style="display: none;"
            >
                <div class="flex items-center justify-between px-4 py-3 bg-slate-50">
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-bold text-slate-800 uppercase tracking-wider">{{ __('Announcements') }}</span>
                        @if(isset($recentNotices) && $recentNotices->count())
                            <span class="rounded-full bg-slate-200 px-2 py-0.5 text-[10px] font-bold text-slate-700">{{ $recentNotices->count() }}</span>
                        @endif
                    </div>
                    <a href="{{ route('notices.index') }}" class="text-[11px] font-semibold text-slate-600 hover:text-slate-900">{{ __('View board') }} &rarr;</a>
                </div>

                <div class="max-h-72 overflow-y-auto divide-y divide-slate-100">
                    @forelse ($recentNotices ?? [] as $notice)
                        <a href="{{ route('notices.show', $notice) }}" class="block px-4 py-3 hover:bg-slate-50 transition">
                            <div class="text-xs font-semibold text-slate-900 truncate">{{ $notice->title }}</div>
                            <div class="mt-1 flex items-center justify-between text-[11px] text-slate-400">
                                <span>{{ $notice->published_at?->diffForHumans() ?? __('Recent') }}</span>
                                <span class="capitalize text-slate-600">{{ is_object($notice->target_audience) ? $notice->target_audience->label() : ($notice->target_audience ?? 'All') }}</span>
                            </div>
                        </a>
                    @empty
                        <div class="p-6 text-center text-xs text-slate-400">
                            {{ __('No announcements at this time.') }}
                        </div>
                    @endforelse
                </div>

                <div class="p-2 bg-slate-50 text-center">
                    <a href="{{ route('notices.index') }}" class="block py-1 text-xs font-semibold text-slate-700 hover:text-slate-900 transition">
                        {{ __('See All School Notices') }}
                    </a>
                </div>
            </div>
        </div>

        <!-- User Dropdown Menu -->
        <x-dropdown align="right" width="48">
            <x-slot name="trigger">
                <button class="inline-flex items-center gap-2 rounded-lg p-1.5 sm:px-2.5 sm:py-1.5 text-sm text-slate-700 hover:bg-slate-100 transition">
                    <div class="flex h-7 w-7 items-center justify-center rounded-full bg-slate-900 text-xs font-bold text-white">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <span class="hidden sm:inline-block max-w-[9rem] truncate font-medium text-slate-900">{{ Auth::user()->name }}</span>
                    <svg class="hidden sm:block h-4 w-4 text-slate-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.17l3.71-3.94a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                    </svg>
                </button>
            </x-slot>
            <x-slot name="content">
                <div class="border-b border-slate-100 px-4 py-2.5">
                    <div class="text-xs font-semibold text-slate-900 truncate">{{ Auth::user()->name }}</div>
                    <div class="text-[11px] text-slate-500 font-medium capitalize mt-0.5">
                        {{ Auth::user()->getRoleNames()->join(', ') }}
                    </div>
                </div>
                <x-dropdown-link :href="route('profile.edit')">
                    <span class="flex items-center gap-2">
                        <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                        {{ __('Profile & Account') }}
                    </span>
                </x-dropdown-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                        <span class="flex items-center gap-2 text-rose-600">
                            <svg class="h-4 w-4 text-rose-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75" />
                            </svg>
                            {{ __('Log Out') }}
                        </span>
                    </x-dropdown-link>
                </form>
            </x-slot>
        </x-dropdown>
    </div>
</header>
