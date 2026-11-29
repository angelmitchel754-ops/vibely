<x-app-layout>
    <div class="mx-auto max-w-6xl space-y-7 px-4 py-8 sm:py-10">
        <header class="soft-card flex flex-wrap items-end justify-between gap-4 rounded-[2rem] px-6 py-7 sm:px-8">
            <div>
                <p class="eyebrow">A little inspiration</p>
                <h1 class="page-heading mt-2">Explore</h1>
            </div>
            <a href="{{ route('hashtags.index') }}" class="text-sm font-semibold text-fuchsia-700 hover:text-fuchsia-900">Browse hashtags →</a>
        </header>
        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($posts as $post)
                @include('posts._card', ['post' => $post])
            @empty
                <p class="col-span-full rounded-2xl bg-white p-8 text-center text-slate-500">There are no posts to explore yet.</p>
            @endforelse
        </div>
        {{ $posts->links() }}
    </div>
</x-app-layout>
