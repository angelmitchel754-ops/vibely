@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-slate-200 bg-white/80 shadow-inner shadow-slate-100/50 focus:border-fuchsia-400 focus:ring-fuchsia-400 dark:border-slate-700 dark:bg-slate-800']) }}>
