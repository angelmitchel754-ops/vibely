<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center rounded-xl border border-transparent bg-rose-600 px-5 py-3 text-xs font-bold uppercase tracking-widest text-white shadow-[0_12px_30px_-14px_rgba(225,29,72,.7)] transition duration-200 hover:-translate-y-0.5 hover:bg-rose-500 focus:outline-none focus:ring-2 focus:ring-rose-400 focus:ring-offset-2']) }}>
    {{ $slot }}
</button>
