<x-app-layout>
    <div class="mx-auto max-w-2xl space-y-5 px-4 py-8 sm:py-10">
        <header class="soft-card rounded-[2rem] px-6 py-7">
            <p class="eyebrow">Keep the good stuff</p>
            <h1 class="page-heading mt-2">Saved posts</h1>
        </header>
        @forelse ($posts as $post)
            @include('posts._card', ['post' => $post])
        @empty
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center">
                <p class="font-semibold text-slate-800">Your saved posts live here.</p>
                <p class="mt-1 text-sm text-slate-500">Tap Save on a post to keep it for later.</p>
            </div>
        @endforelse
        {{ $posts->links() }}
    </div>
</x-app-layout>
