<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-rose-600 to-red-600 px-4 py-2.5 text-xs font-bold uppercase tracking-wider text-white shadow-xs shadow-rose-500/20 hover:from-rose-500 hover:to-red-500 hover:shadow-md hover:shadow-rose-500/30 active:scale-[0.98] focus:outline-none focus:ring-2 focus:ring-rose-500 focus:ring-offset-2 disabled:opacity-50 transition-all duration-150']) }}>
    {{ $slot }}
</button>
