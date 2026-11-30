<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <link rel="icon" type="image/png" href="/vibely.png?v=3">
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'Vibely') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <main class="relative min-h-screen overflow-hidden bg-[#fbf8ff] text-slate-950">
            <div class="absolute inset-0 bg-[linear-gradient(135deg,rgba(255,247,252,.95)_0%,rgba(246,244,255,.95)_55%,rgba(255,255,255,.98)_100%)]"></div>
            <div class="absolute -left-28 top-[-10rem] h-[28rem] w-[28rem] rounded-full bg-fuchsia-200/55 blur-3xl"></div>
            <div class="absolute -bottom-40 right-[-8rem] h-[32rem] w-[32rem] rounded-full bg-violet-200/55 blur-3xl"></div>
            <nav class="relative mx-auto flex max-w-7xl items-center justify-between px-5 py-6 sm:px-8">
                <a href="/" class="text-2xl font-black tracking-tight">vibely<span class="text-fuchsia-400">.</span></a>
                @auth
                    <a href="{{ route('feed') }}" class="rounded-full border border-violet-200/70 bg-white/70 px-5 py-2.5 text-sm font-bold text-slate-800 shadow-sm backdrop-blur hover:bg-white">Open app</a>
                @else
                    <div class="flex items-center gap-2">
                        <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-semibold text-slate-600 hover:text-slate-950">Log in</a>
                        <a href="{{ route('register') }}" class="rounded-full bg-slate-950 px-5 py-2.5 text-sm font-bold text-white shadow-[0_12px_30px_-15px_rgba(15,23,42,.8)] hover:bg-violet-950">Join Vibely</a>
                    </div>
                @endauth
            </nav>

            <section class="relative mx-auto grid min-h-[calc(100vh-88px)] max-w-7xl items-center px-5 pb-16 sm:px-8 lg:grid-cols-[1.05fr_.95fr]">
                <div class="py-12">
                    <p class="text-xs font-bold uppercase tracking-[0.24em] text-fuchsia-600">Your people. Your moments.</p>
                    <h1 class="mt-5 max-w-3xl text-5xl font-extrabold leading-[1.02] tracking-tight sm:text-7xl">Find your people.<br><span class="bg-gradient-to-r from-fuchsia-600 to-violet-600 bg-clip-text text-transparent">Share your vibe.</span></h1>
                    <p class="mt-6 max-w-xl text-lg leading-8 text-slate-600">A more human social space for photos, thoughts, stories, conversations, and the little things that make your day.</p>
                    @auth
                        <a href="{{ route('feed') }}" class="mt-8 inline-flex rounded-xl bg-fuchsia-600 px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-fuchsia-950/30 hover:bg-fuchsia-500">Go to your feed</a>
                    @else
                        <div class="mt-8 flex flex-wrap items-center gap-3">
                            <a href="{{ route('register') }}" class="inline-flex rounded-xl bg-fuchsia-600 px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-fuchsia-950/30 hover:bg-fuchsia-500">Create an account</a>
                            <a href="{{ route('login') }}" class="inline-flex rounded-xl border border-violet-200 bg-white/70 px-6 py-3.5 text-sm font-bold text-slate-800 shadow-sm hover:bg-white">Log in</a>
                        </div>
                    @endauth
                </div>
                <div class="relative hidden lg:block">
                    <div class="absolute inset-10 rounded-full bg-fuchsia-500/20 blur-3xl"></div>
                    <div class="relative ml-auto w-[82%] rotate-2 rounded-[2rem] border border-white/10 bg-white/[0.07] p-5 backdrop-blur-xl">
                        <div class="rounded-[1.4rem] bg-slate-900 p-5">
                            <div class="flex items-center gap-3">
                                <div class="h-11 w-11 rounded-full bg-gradient-to-br from-fuchsia-400 to-violet-600"></div>
                                <div><div class="h-3 w-28 rounded-full bg-slate-700"></div><div class="mt-2 h-2 w-16 rounded-full bg-slate-800"></div></div>
                            </div>
                            <div class="mt-5 h-52 rounded-2xl bg-gradient-to-br from-fuchsia-400 via-rose-400 to-violet-600"></div>
                            <div class="mt-5 flex justify-between text-sm text-slate-300"><span>♥ 248</span><span>12 comments</span></div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </body>
</html>
