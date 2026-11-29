<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center rounded-xl border border-transparent bg-gradient-to-r from-fuchsia-600 to-violet-600 px-5 py-3 text-xs font-bold uppercase tracking-widest text-white shadow-[0_12px_30px_-14px_rgba(192,38,211,.8)] transition duration-200 hover:-translate-y-0.5 hover:from-fuchsia-500 hover:to-violet-500 focus:outline-none focus:ring-2 focus:ring-fuchsia-400 focus:ring-offset-2 active:translate-y-0']) }}>
    {{ $slot }}
</button>
