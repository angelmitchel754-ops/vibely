<x-app-layout>
    <div class="mx-auto max-w-3xl space-y-6 px-4 py-8 sm:py-10">
        <header>
            <p class="eyebrow">Find your people</p>
            <h1 class="page-heading mt-2">Search people</h1>
        </header>

        <form method="GET" action="{{ route('people.index') }}" class="flex gap-2">
            <label for="people-search" class="sr-only">Search by name</label>
            <input id="people-search" type="search" name="q" value="{{ $term }}" maxlength="100" placeholder="Search by name…" class="min-w-0 flex-1 rounded-xl border-slate-300 focus:border-fuchsia-500 focus:ring-fuchsia-500">
            <button class="rounded-xl bg-slate-900 px-5 py-2 font-semibold text-white hover:bg-slate-700">Search</button>
        </form>

        <div class="soft-card divide-y divide-slate-100/80 rounded-[2rem]">
            @forelse ($people as $person)
                <article class="flex items-center gap-4 p-4">
                    <a href="{{ route('profile.show', $person) }}"><x-avatar :user="$person" size="h-12 w-12" /></a>
                    <div class="min-w-0 flex-1">
                        <a href="{{ route('profile.show', $person) }}" class="font-semibold text-slate-900 hover:text-fuchsia-700">{{ $person->name }}</a>
                        @if ($person->bio)<p class="mt-1 line-clamp-2 text-sm text-slate-500">{{ $person->bio }}</p>@endif
                    </div>
                    <form action="{{ route('follow.toggle', $person) }}" method="POST">
                        @csrf
                        <button class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">{{ auth()->user()->isFollowing($person) ? 'Following' : 'Follow' }}</button>
                    </form>
                </article>
            @empty
                <p class="p-8 text-center text-slate-500">No people found{{ $term ? ' for “'.$term.'”' : '' }}.</p>
            @endforelse
        </div>
        {{ $people->links() }}
    </div>
</x-app-layout>
