<x-app-layout>
    <div class="mx-auto max-w-3xl space-y-5 px-4 py-8 sm:py-10">
        <header>
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-fuchsia-600">Personalize your account</p>
            <h1 class="mt-2 text-3xl font-extrabold text-slate-900">Profile settings</h1>
        </header>
        <div class="space-y-5">
            <div class="soft-card rounded-[1.75rem] p-5 dark:border-slate-800 dark:bg-slate-900/95 dark:shadow-none sm:p-8">
                <div class="max-w-2xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>
            <div class="soft-card rounded-[1.75rem] p-5 dark:border-slate-800 dark:bg-slate-900/95 dark:shadow-none sm:p-8">
                <div class="max-w-2xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>
            <div class="rounded-[1.75rem] border border-rose-200/80 bg-white/85 p-5 shadow-[0_18px_50px_-24px_rgba(225,29,72,.18)] backdrop-blur-xl dark:border-rose-900/60 dark:bg-slate-900/95 dark:shadow-none sm:p-8">
                <div class="max-w-2xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
