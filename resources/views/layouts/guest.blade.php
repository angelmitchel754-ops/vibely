<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Vibely') }}</title>

        <script>
            const theme = localStorage.getItem('vibely-theme');
            if (theme === 'dark' || (theme === null && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            }
        </script>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-900 antialiased">
        <div class="relative min-h-screen overflow-hidden bg-[#fdf9ff]">
            <div class="absolute inset-0 bg-[linear-gradient(135deg,rgba(253,242,248,.95)_0%,rgba(245,243,255,.95)_55%,rgba(255,255,255,.98)_100%)]"></div>
            <div class="absolute -left-24 top-[-8rem] h-80 w-80 rounded-full bg-fuchsia-200/60 blur-3xl"></div>
            <div class="absolute -bottom-32 right-[-5rem] h-96 w-96 rounded-full bg-violet-200/60 blur-3xl"></div>
            <div class="relative mx-auto grid min-h-screen max-w-6xl items-center lg:grid-cols-[1fr_430px]">
                <div class="hidden px-12 text-slate-950 lg:block">
                    <a href="/" class="inline-flex items-center gap-2 text-3xl font-black tracking-tight">vibely<span class="text-fuchsia-500">.</span></a>
                    <p class="mt-8 max-w-lg text-5xl font-extrabold leading-[1.08]">Share the moments that make you feel alive.</p>
                    <p class="mt-5 max-w-md text-lg leading-8 text-slate-600">A bright, thoughtful place to connect with people and discover what they are vibing with.</p>
                </div>
                <div class="mx-auto w-full max-w-md px-5 py-10 sm:px-8 lg:mx-0">
                    <a href="/" class="mb-8 inline-flex items-center gap-2 text-2xl font-black tracking-tight text-slate-950 lg:hidden">vibely<span class="text-fuchsia-500">.</span></a>
                    <div class="rounded-[2rem] border border-white/80 bg-white/85 p-7 shadow-[0_30px_80px_-35px_rgba(76,29,149,.35)] backdrop-blur-2xl sm:p-8 dark:border-slate-700 dark:bg-slate-900">
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
