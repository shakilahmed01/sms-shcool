<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-teal-600 to-emerald-600 px-4 py-2.5 text-xs font-bold uppercase tracking-wider text-white shadow-sm shadow-teal-500/20 transition-all duration-200 hover:from-teal-500 hover:to-emerald-500 hover:shadow-md hover:shadow-teal-500/30 active:scale-[0.98] focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2 disabled:opacity-50']) }}>
    {{ $slot }}
</button>
