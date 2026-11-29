<article id="post-{{ $post->id }}" class="post-card soft-card overflow-hidden rounded-[1.75rem] p-5 transition duration-300 hover:-translate-y-1 hover:shadow-[0_24px_55px_-28px_rgba(76,29,149,.38)] dark:border-slate-800 dark:bg-slate-900/90" data-post-id="{{ $post->id }}" data-like-status="{{ route('posts.likes.status', $post) }}">
    <header class="flex items-center justify-between gap-3">
        <a href="{{ route('profile.show', $post->user) }}" class="group flex min-w-0 items-center gap-3">
            <x-avatar :user="$post->user" />
            <span class="truncate font-bold text-slate-900 group-hover:text-fuchsia-700">{{ $post->user->name }}</span>
        </a>
        <time class="shrink-0 text-xs text-slate-500" datetime="{{ $post->created_at->toIso8601String() }}">{{ $post->created_at->diffForHumans() }}</time>
    </header>

    @if ($post->content !== '')
        <p class="mt-4 whitespace-pre-line text-[15px] leading-7 text-slate-800">{{ $post->content }}</p>
    @endif

    @if ($post->image)
        <img src="{{ asset('storage/'.$post->image) }}" alt="Post by {{ $post->user->name }}" class="mt-4 max-h-[34rem] w-full rounded-xl object-cover">
    @endif

    @if ($post->vibe_tags)
        <div class="mt-3 flex flex-wrap gap-2">
            @foreach ($post->vibe_tags as $tag)
                <span class="rounded-full bg-fuchsia-50 px-3 py-1 text-xs font-medium text-fuchsia-700">✦ {{ $tag }}</span>
            @endforeach
        </div>
    @endif

    <div class="mt-4 flex flex-wrap items-center gap-3 border-t border-slate-100 pt-3">
        <form action="{{ route('posts.like', $post) }}" method="POST" class="like-form">
            @csrf
            <button type="submit" class="like-button rounded-lg px-3 py-2 text-sm font-medium text-rose-600 hover:bg-rose-50" aria-pressed="{{ $post->likes->contains('user_id', auth()->id()) ? 'true' : 'false' }}">
                <span aria-hidden="true">♥</span>
                <span class="like-count">{{ $post->likes_count ?? $post->likes->count() }}</span>
                <span>likes</span>
            </button>
        </form>

        <a href="#post-{{ $post->id }}-comments" class="rounded-lg px-3 py-2 text-sm text-slate-600 hover:bg-slate-50">
            {{ $post->comments->count() }} comments
        </a>

        <form action="{{ route('bookmarks.toggle', $post) }}" method="POST" class="ms-auto">
            @csrf
            <button type="submit" class="rounded-lg px-3 py-2 text-sm font-medium text-indigo-600 hover:bg-indigo-50">
                {{ auth()->user()->bookmarks->contains('id', $post->id) ? 'Saved' : 'Save' }}
            </button>
        </form>

        @if (auth()->id() === $post->user_id)
            <form action="{{ route('posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Delete this post?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="rounded-lg px-3 py-2 text-sm text-slate-500 hover:bg-slate-100">Delete</button>
            </form>
        @endif
    </div>

    <div id="post-{{ $post->id }}-comments" class="mt-2 space-y-2">
        @foreach ($post->comments as $comment)
            <p class="text-sm text-slate-700"><a class="font-semibold" href="{{ route('profile.show', $comment->user) }}">{{ $comment->user->name }}</a> {{ $comment->content }}</p>
        @endforeach
    </div>

    <form action="{{ route('posts.comment', $post) }}" method="POST" class="mt-3 flex gap-2">
        @csrf
        <label for="comment-{{ $post->id }}" class="sr-only">Write a comment</label>
        <input id="comment-{{ $post->id }}" name="content" maxlength="1000" required placeholder="Add a comment…" class="min-w-0 flex-1 rounded-lg border-slate-300 text-sm focus:border-fuchsia-500 focus:ring-fuchsia-500">
        <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">Send</button>
    </form>
</article>
