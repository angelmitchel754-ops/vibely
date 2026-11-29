<x-app-layout>
    <div class="mx-auto max-w-3xl space-y-6 px-4 py-8">
        <section class="soft-card relative overflow-hidden rounded-[2rem] p-6 dark:border-slate-800 dark:bg-slate-900/95 dark:shadow-none sm:p-8">
            <div class="absolute -right-20 -top-24 h-56 w-56 rounded-full bg-fuchsia-200/50 blur-3xl dark:bg-fuchsia-900/20"></div>
            <div class="flex flex-col items-center gap-5 text-center sm:flex-row sm:text-left">
                <x-avatar :user="$user" size="h-24 w-24 text-3xl" />
                <div class="min-w-0 flex-1">
                    <h1 class="text-2xl font-bold text-slate-900">{{ $user->name }}</h1>
                    @if ($user->bio)
                        <p class="mt-2 whitespace-pre-line text-slate-600">{{ $user->bio }}</p>
                    @else
                        <p class="mt-2 text-sm text-slate-400">No bio yet.</p>
                    @endif
                    <div class="mt-4 flex flex-wrap justify-center gap-5 text-sm text-slate-600 sm:justify-start">
                        <span><strong class="text-slate-900">{{ $posts->count() }}</strong> posts</span>
                        <span><strong class="text-slate-900">{{ $user->followers->count() }}</strong> followers</span>
                        <span><strong class="text-slate-900">{{ $user->following->count() }}</strong> following</span>
                    </div>
                </div>
                <div class="flex gap-2">
                    @if (auth()->id() === $user->id)
                        <a href="{{ route('profile.edit') }}" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Edit profile</a>
                    @else
                        <form action="{{ route('follow.toggle', $user) }}" method="POST">
                            @csrf
                            <button class="rounded-xl bg-fuchsia-600 px-4 py-2 text-sm font-semibold text-white hover:bg-fuchsia-700">{{ auth()->user()->isFollowing($user) ? 'Following' : 'Follow' }}</button>
                        </form>
                        <a href="{{ route('messages.show', $user) }}" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Message</a>
                    @endif
                </div>
            </div>
            @if ($stories->isNotEmpty())
                <a href="{{ route('stories.index') }}" class="mt-5 inline-flex rounded-full border border-fuchsia-300 px-4 py-2 text-sm font-semibold text-fuchsia-700">View {{ $stories->count() }} active {{ \Illuminate\Support\Str::plural('story', $stories->count()) }}</a>
            @endif
        </section>

        <section class="space-y-4">
            <h2 class="text-lg font-semibold text-slate-900">Posts</h2>
            @forelse ($posts as $post)
                @include('posts._card', ['post' => $post])
            @empty
                <p class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-slate-500">No posts yet.</p>
            @endforelse
        </section>
    </div>
</x-app-layout>
