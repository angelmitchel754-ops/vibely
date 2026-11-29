<nav x-data="{ open: false, darkMode: document.documentElement.classList.contains('dark'), toggleTheme() { this.darkMode = !this.darkMode; document.documentElement.classList.toggle('dark', this.darkMode); localStorage.setItem('vibely-theme', this.darkMode ? 'dark' : 'light'); } }" class="sticky top-0 z-40 border-b border-fuchsia-100/70 bg-white/75 shadow-[0_8px_30px_-20px_rgba(76,29,149,.28)] backdrop-blur-2xl dark:border-slate-800 dark:bg-slate-950/85">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex min-h-16 items-center justify-between gap-4">
            <a href="{{ route('feed') }}" class="shrink-0 text-xl font-black tracking-tight text-fuchsia-700 drop-shadow-sm">vibely<span class="text-violet-400">.</span></a>
            <div class="hidden items-center gap-1 overflow-x-auto rounded-full border border-slate-100 bg-slate-50/70 p-1 lg:flex dark:border-slate-800 dark:bg-slate-900/70">
                <a href="{{ route('feed') }}" class="rounded-full px-3 py-2 text-sm font-semibold {{ request()->routeIs('feed') ? 'bg-white text-fuchsia-700 shadow-sm dark:bg-slate-800' : 'text-slate-500 hover:text-slate-900' }}">Feed</a>
                <a href="{{ route('explore') }}" class="rounded-full px-3 py-2 text-sm font-semibold {{ request()->routeIs('explore') ? 'bg-white text-fuchsia-700 shadow-sm dark:bg-slate-800' : 'text-slate-500 hover:text-slate-900' }}">Explore</a>
                <a href="{{ route('people.index') }}" class="rounded-full px-3 py-2 text-sm font-semibold {{ request()->routeIs('people.*') ? 'bg-white text-fuchsia-700 shadow-sm dark:bg-slate-800' : 'text-slate-500 hover:text-slate-900' }}">People</a>
                <a href="{{ route('hashtags.index') }}" class="rounded-full px-3 py-2 text-sm font-semibold {{ request()->routeIs('hashtags.*') ? 'bg-white text-fuchsia-700 shadow-sm dark:bg-slate-800' : 'text-slate-500 hover:text-slate-900' }}">Hashtags</a>
                <a href="{{ route('stories.index') }}" class="rounded-full px-3 py-2 text-sm font-semibold {{ request()->routeIs('stories.*') ? 'bg-white text-fuchsia-700 shadow-sm dark:bg-slate-800' : 'text-slate-500 hover:text-slate-900' }}">Stories</a>
                <a href="{{ route('bookmarks.index') }}" class="rounded-full px-3 py-2 text-sm font-semibold {{ request()->routeIs('bookmarks.*') ? 'bg-white text-fuchsia-700 shadow-sm dark:bg-slate-800' : 'text-slate-500 hover:text-slate-900' }}">Saved</a>
                <a href="{{ route('messages.index') }}" class="rounded-full px-3 py-2 text-sm font-semibold {{ request()->routeIs('messages.*') ? 'bg-white text-fuchsia-700 shadow-sm dark:bg-slate-800' : 'text-slate-500 hover:text-slate-900' }}">Messages</a>
                <a href="{{ route('notifications.index') }}" class="relative rounded-full px-3 py-2 text-sm font-semibold {{ request()->routeIs('notifications.*') ? 'bg-white text-fuchsia-700 shadow-sm dark:bg-slate-800' : 'text-slate-500 hover:text-slate-900' }}">
                    Activity
                    @if (Auth::user()->unreadNotifications()->count())
                        <span class="absolute -right-3 -top-2 h-2 w-2 rounded-full bg-rose-500"></span>
                    @endif
                </a>
            </div>
            <div class="hidden items-center gap-3 lg:flex">
                <button type="button" @click="toggleTheme()" :aria-pressed="darkMode" :aria-label="darkMode ? 'Switch to light mode' : 'Switch to dark mode'" title="Toggle dark mode" class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800">
                    <svg x-show="!darkMode" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4" stroke-width="2" /><path stroke-linecap="round" stroke-width="2" d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42" /></svg>
                    <svg x-show="darkMode" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.5 15.5A8.5 8.5 0 018.5 3.5 8.5 8.5 0 1020.5 15.5z" /></svg>
                </button>
                <a href="{{ route('profile.show', Auth::user()) }}" class="flex items-center gap-2 rounded-full border border-slate-100 bg-white px-2 py-1.5 pr-3 text-sm font-semibold text-slate-700 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <x-avatar :user="Auth::user()" size="h-8 w-8" />
                    {{ Auth::user()->name }}
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="text-sm text-slate-500 hover:text-slate-800">Log out</button>
                </form>
            </div>
            <button type="button" @click="toggleTheme()" :aria-pressed="darkMode" :aria-label="darkMode ? 'Switch to light mode' : 'Switch to dark mode'" title="Toggle dark mode" class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800 lg:hidden">
                <svg x-show="!darkMode" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4" stroke-width="2" /><path stroke-linecap="round" stroke-width="2" d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42" /></svg>
                <svg x-show="darkMode" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.5 15.5A8.5 8.5 0 018.5 3.5 8.5 8.5 0 1020.5 15.5z" /></svg>
            </button>
            <button type="button" @click="open = !open" class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 lg:hidden" aria-label="Toggle navigation">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
            </button>
        </div>
        <div x-show="open" x-transition class="space-y-1 border-t border-slate-100 py-3 lg:hidden">
            @foreach ([
                ['Feed', route('feed')],
                ['Explore', route('explore')],
                ['People', route('people.index')],
                ['Hashtags', route('hashtags.index')],
                ['Stories', route('stories.index')],
                ['Saved posts', route('bookmarks.index')],
                ['Messages', route('messages.index')],
                ['Activity', route('notifications.index')],
                ['Edit profile', route('profile.edit')],
            ] as [$label, $url])
                <a href="{{ $url }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-fuchsia-50 hover:text-fuchsia-700">{{ $label }}</a>
            @endforeach
            <form method="POST" action="{{ route('logout') }}" class="px-3 pt-2">
                @csrf
                <button class="text-sm text-slate-500 hover:text-slate-800">Log out</button>
            </form>
        </div>
    </div>
</nav>
