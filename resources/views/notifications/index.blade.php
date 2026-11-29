<x-app-layout>
    <div class="mx-auto max-w-2xl space-y-5 px-4 py-8 sm:py-10">
        <header class="soft-card flex items-end justify-between gap-3 rounded-[2rem] px-6 py-7">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wide text-fuchsia-600">Stay in the loop</p>
                <h1 class="mt-1 text-3xl font-bold text-slate-900">Activity</h1>
            </div>
            @if ($notifications->contains(fn ($notification) => $notification->unread()))
                <form action="{{ route('notifications.read-all') }}" method="POST">
                    @csrf
                    <button class="text-sm font-semibold text-fuchsia-700 hover:text-fuchsia-900">Mark all read</button>
                </form>
            @endif
        </header>

        <div class="soft-card divide-y divide-slate-100/80 rounded-[2rem]">
            @forelse ($notifications as $notification)
                @php($data = $notification->data)
                <article class="flex items-start gap-3 p-4 {{ $notification->unread() ? 'bg-fuchsia-50/60' : '' }}">
                    @if ($actor = $actors->get($data['actor_id'] ?? 0))
                        <a href="{{ route('profile.show', $actor) }}"><x-avatar :user="$actor" size="h-10 w-10" /></a>
                    @else
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-fuchsia-100 text-fuchsia-700">✦</span>
                    @endif
                    <div class="min-w-0 flex-1">
                        <p class="text-sm text-slate-800">
                            <span class="font-semibold">{{ $data['actor_name'] ?? 'Someone' }}</span>
                            @switch($data['activity'] ?? '')
                                @case('like') liked your post. @break
                                @case('comment') commented on your post. @break
                                @case('follow') started following you. @break
                                @case('message') sent you a message. @break
                                @default interacted with you.
                            @endswitch
                        </p>
                        <p class="mt-1 text-xs text-slate-500">{{ $notification->created_at->diffForHumans() }}</p>
                    </div>
                    @if (($data['activity'] ?? '') === 'message' && isset($data['actor_id']))
                        <a href="{{ route('messages.show', $data['actor_id']) }}" class="text-sm font-semibold text-fuchsia-700">Reply</a>
                    @elseif (isset($data['post_id']))
                        <a href="{{ route('feed') }}#post-{{ $data['post_id'] }}" class="text-sm font-semibold text-fuchsia-700">View</a>
                    @endif
                </article>
            @empty
                <p class="p-8 text-center text-slate-500">You're all caught up. New activity will show up here.</p>
            @endforelse
        </div>
        {{ $notifications->links() }}
    </div>
</x-app-layout>
