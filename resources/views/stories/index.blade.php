<x-app-layout>
    <div class="mx-auto max-w-5xl space-y-6 px-4 py-8 sm:py-10">
        <header>
            <p class="eyebrow">Little moments, here for a day</p>
            <h1 class="page-heading mt-2">Stories</h1>
        </header>

        <form action="{{ route('stories.store') }}" method="POST" enctype="multipart/form-data" class="soft-card grid gap-3 rounded-[1.75rem] p-5 sm:grid-cols-[1fr_auto]">
            @csrf
            <div class="space-y-3">
                <label for="story-caption" class="sr-only">Story caption</label>
                <input id="story-caption" name="caption" maxlength="280" placeholder="What's happening? Add a caption or photo…" class="w-full rounded-xl border-slate-300 focus:border-fuchsia-500 focus:ring-fuchsia-500">
                <input type="file" name="image" accept="image/*" class="text-sm text-slate-500">
                @error('caption') <p class="text-sm text-rose-600">{{ $message }}</p> @enderror
                @error('image') <p class="text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>
            <button type="submit" class="self-end rounded-xl bg-fuchsia-600 px-5 py-3 text-sm font-semibold text-white hover:bg-fuchsia-700">Add story</button>
        </form>

        @forelse ($stories as $userStories)
            @php($storyUser = $userStories->first()->user)
            <section class="space-y-3 rounded-2xl border border-slate-200 bg-white p-5">
                <header class="flex items-center gap-3">
                    <a href="{{ route('profile.show', $storyUser) }}"><x-avatar :user="$storyUser" /></a>
                    <div>
                        <a href="{{ route('profile.show', $storyUser) }}" class="font-semibold text-slate-900">{{ $storyUser->name }}</a>
                        <p class="text-xs text-slate-500">{{ $userStories->first()->created_at->diffForHumans() }}</p>
                    </div>
                </header>
                <div class="grid gap-3 sm:grid-cols-2">
                    @foreach ($userStories as $story)
                        <article class="overflow-hidden rounded-xl bg-slate-950 text-white">
                            @if ($story->media_path)
                                <img src="{{ asset('storage/'.$story->media_path) }}" alt="Story by {{ $storyUser->name }}" class="max-h-[30rem] w-full object-cover">
                            @endif
                            @if ($story->caption)
                                <p class="p-4">{{ $story->caption }}</p>
                            @endif
                            <div class="flex items-center justify-between px-4 pb-3 text-xs text-slate-300">
                                <span>Expires {{ $story->expires_at->diffForHumans() }}</span>
                                @if (auth()->id() === $story->user_id)
                                    <form action="{{ route('stories.destroy', $story) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-white underline">Delete</button>
                                    </form>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @empty
            <p class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center text-slate-500">No active stories yet. Share the first one.</p>
        @endforelse
    </div>
</x-app-layout>
