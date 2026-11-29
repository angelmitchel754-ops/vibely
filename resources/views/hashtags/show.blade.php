<x-app-layout>
    <div class="mx-auto max-w-2xl space-y-5 px-4 py-8 sm:py-10">
        <header class="soft-card rounded-[2rem] px-6 py-7">
            <a href="{{ route('hashtags.index') }}" class="text-sm font-semibold text-fuchsia-700">← All hashtags</a>
            <h1 class="mt-2 text-3xl font-bold text-slate-900">#{{ $tag }}</h1>
            <p class="mt-1 text-sm text-slate-500">{{ $posts->count() }} {{ \Illuminate\Support\Str::plural('post', $posts->count()) }}</p>
        </header>
        @forelse ($posts as $post)
            @include('posts._card', ['post' => $post])
        @empty
            <p class="rounded-2xl bg-white p-8 text-center text-slate-500">No posts with this hashtag yet.</p>
        @endforelse
    </div>
</x-app-layout>
