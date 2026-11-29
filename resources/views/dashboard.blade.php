<x-app-layout>
    <div class="mx-auto max-w-5xl px-4 py-10">
        <section class="relative overflow-hidden rounded-[2.25rem] bg-gradient-to-br from-slate-950 via-violet-950 to-fuchsia-950 p-8 text-white shadow-[0_28px_70px_-32px_rgba(76,29,149,.8)] sm:p-12">
            <div class="absolute -right-20 -top-24 h-72 w-72 rounded-full bg-fuchsia-400/20 blur-3xl"></div>
            <p class="relative text-xs font-bold uppercase tracking-[0.2em] text-fuchsia-300">Welcome to Vibely</p>
            <h1 class="mt-3 text-4xl font-extrabold tracking-tight">You're right where you belong.</h1>
            <p class="mt-3 max-w-xl text-slate-300">Catch up with friends, share what inspires you, and find new people to vibe with.</p>
            <a href="{{ route('feed') }}" class="mt-6 inline-flex rounded-xl bg-fuchsia-600 px-5 py-3 text-sm font-bold text-white hover:bg-fuchsia-500">Open your feed</a>
        </section>
    </div>
</x-app-layout>
