@php
$flash = null;
if (session('success')) {
    $flash = ['type' => 'success', 'message' => session('success'), 'title' => 'Success'];
} elseif (session('status')) {
    $statusMsg = session('status');
    // Map common status keys to user-friendly messages
    if ($statusMsg === 'settings-updated') $statusMsg = 'School settings updated successfully.';
    if ($statusMsg === 'profile-updated') $statusMsg = 'Your profile has been updated.';
    $flash = ['type' => 'success', 'message' => $statusMsg, 'title' => 'Success'];
} elseif (session('error')) {
    $flash = ['type' => 'error', 'message' => session('error'), 'title' => 'Error'];
} elseif (session('warning')) {
    $flash = ['type' => 'warning', 'message' => session('warning'), 'title' => 'Notice'];
}
@endphp

@if ($flash)
    <div
        x-data="{
            show: true,
            progress: 100,
            init() {
                const interval = setInterval(() => {
                    this.progress -= 2;
                    if (this.progress <= 0) {
                        clearInterval(interval);
                        this.show = false;
                    }
                }, 100);
            }
        }"
        x-show="show"
        x-cloak
        x-transition:enter="transform ease-out duration-300 transition"
        x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
        x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed bottom-5 right-5 z-50 max-w-md overflow-hidden rounded-2xl border border-slate-200/80 bg-white/95 p-4 shadow-xl backdrop-blur-xl ring-1 ring-black/5"
        role="alert"
    >
        <div class="flex items-start gap-3">
            @if ($flash['type'] === 'success')
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 ring-1 ring-emerald-600/20">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                    </svg>
                </div>
            @elseif ($flash['type'] === 'error')
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-rose-50 text-rose-600 ring-1 ring-rose-600/20">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                    </svg>
                </div>
            @else
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-600 ring-1 ring-amber-600/20">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                    </svg>
                </div>
            @endif

            <div class="min-w-0 flex-1 pt-0.5">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-500">{{ $flash['title'] }}</p>
                <p class="mt-0.5 text-sm font-medium text-slate-800">{{ $flash['message'] }}</p>
            </div>

            <button
                @click="show = false"
                class="rounded-lg p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-600 transition"
            >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Auto-dismiss progress bar -->
        <div class="absolute inset-x-0 bottom-0 h-1 bg-slate-100">
            <div
                class="h-full bg-gradient-to-r {{ $flash['type'] === 'success' ? 'from-teal-500 to-emerald-500' : ($flash['type'] === 'error' ? 'from-rose-500 to-red-500' : 'from-amber-500 to-orange-500') }} transition-all duration-100 ease-linear"
                :style="'width: ' + progress + '%'"
            ></div>
        </div>
    </div>
@endif
