@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'rounded-xl border-slate-200/90 bg-white px-3.5 py-2 text-sm text-slate-800 placeholder-slate-400 shadow-xs transition-all focus:border-teal-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-teal-500/10 disabled:bg-slate-50 disabled:text-slate-500']) }}>
