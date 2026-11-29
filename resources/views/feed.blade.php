<x-app-layout>
    <div class="mx-auto max-w-2xl space-y-6 px-4 py-8 sm:py-10">
        <section class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-slate-950 via-violet-950 to-fuchsia-950 p-6 text-white shadow-[0_24px_60px_-28px_rgba(76,29,149,.75)] sm:p-8">
            <div class="absolute -right-12 -top-20 h-64 w-64 rounded-full bg-fuchsia-400/25 blur-3xl"></div>
            <div class="absolute bottom-[-7rem] left-1/3 h-48 w-48 rounded-full bg-violet-400/20 blur-3xl"></div>
            <div class="relative">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-fuchsia-300">Your corner of the internet</p>
                <h1 class="mt-2 text-3xl font-extrabold tracking-tight">Good morning, {{ explode(' ', auth()->user()->name)[0] }}.</h1>
                <p class="mt-2 max-w-md text-sm text-slate-300">Share a moment and add a vibe that feels like you.</p>
            </div>
        </section>

        @if (session('success'))
            <p class="rounded-xl bg-emerald-50 p-3 text-sm text-emerald-800">{{ session('success') }}</p>
        @endif

        <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data" class="soft-card space-y-4 rounded-[1.75rem] p-5 sm:p-6">
            @csrf
            <label for="post-content" class="block text-sm font-semibold text-slate-800">What's your vibe today?</label>
            <textarea id="post-content" name="content" rows="3" maxlength="2200" placeholder="Share a thought, a moment, or a #hashtag…" class="w-full resize-none rounded-2xl border-slate-200 bg-slate-50/70 px-4 py-3 text-slate-800 shadow-inner shadow-slate-100/60 focus:border-fuchsia-400 focus:ring-fuchsia-400 dark:border-slate-700 dark:bg-slate-800/80">{{ old('content') }}</textarea>
            @error('content') <p class="text-sm text-rose-600">{{ $message }}</p> @enderror
            <div>
                <p class="mb-2 text-sm font-medium text-slate-700">Add vibe tags (up to 5)</p>
                <div class="flex flex-wrap gap-2">
                    @foreach ($vibeTags as $tag)
                        <label class="cursor-pointer">
                            <input type="checkbox" name="vibe_tags[]" value="{{ $tag }}" @checked(in_array($tag, old('vibe_tags', []))) class="peer sr-only">
                            <span class="inline-block rounded-full border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-600 shadow-sm peer-checked:border-fuchsia-300 peer-checked:bg-fuchsia-50 peer-checked:text-fuchsia-700 peer-checked:shadow-fuchsia-100 dark:bg-slate-800">{{ $tag }}</span>
                        </label>
                    @endforeach
                </div>
                @error('vibe_tags') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div class="flex flex-wrap items-center justify-between gap-3">
                <input type="file" name="image" accept="image/*" class="max-w-full text-sm text-slate-500">
                <button type="submit" class="rounded-xl bg-fuchsia-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-fuchsia-700">Share post</button>
            </div>
            @error('image') <p class="text-sm text-rose-600">{{ $message }}</p> @enderror
        </form>

        <div class="space-y-4">
            @forelse ($posts as $post)
                @include('posts._card', ['post' => $post])
            @empty
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center text-slate-500">No posts yet. Be the first to share something.</div>
            @endforelse
        </div>
        {{ $posts->links() }}
    </div>
</x-app-layout>
