<x-app-layout>
    <div class="mx-auto max-w-3xl space-y-6 px-4 py-8 sm:py-10">
        <header>
            <p class="eyebrow">What's trending</p>
            <h1 class="page-heading mt-2">Hashtags</h1>
        </header>
        @if ($hashtags->isEmpty())
            <p class="rounded-2xl bg-white p-8 text-center text-slate-500">Hashtags from posts will show up here.</p>
        @else
            <div class="grid gap-3 sm:grid-cols-2">
                @foreach ($hashtags as $tag => $count)
                    <a href="{{ route('hashtags.show', $tag) }}" class="flex items-center justify-between rounded-2xl border border-slate-200 bg-white p-5 hover:border-fuchsia-300 hover:bg-fuchsia-50">
                        <span class="font-semibold text-fuchsia-700">#{{ $tag }}</span>
                        <span class="text-sm text-slate-500">{{ $count }} {{ \Illuminate\Support\Str::plural('post', $count) }}</span>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</x-app-layout>
