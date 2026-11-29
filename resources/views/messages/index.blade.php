<x-app-layout>
    <div class="mx-auto max-w-6xl px-4 py-8 sm:py-10">
        <header class="mb-5">
            <p class="eyebrow">Say hi</p>
            <h1 class="page-heading mt-2">Messages</h1>
        </header>

        <div class="soft-card grid min-h-[32rem] overflow-hidden rounded-[2rem] md:grid-cols-[16rem_1fr]">
            <aside class="border-b border-slate-200 md:border-b-0 md:border-r">
                <div class="border-b border-slate-100 p-4 font-semibold text-slate-800">Your conversations</div>
                @forelse ($contacts as $contact)
                    <a href="{{ route('messages.show', $contact) }}" class="flex items-center gap-3 border-b border-slate-100 p-4 hover:bg-fuchsia-50 {{ $activeUser?->is($contact) ? 'bg-fuchsia-50' : '' }}">
                        <x-avatar :user="$contact" />
                        <span class="truncate text-sm font-medium text-slate-800">{{ $contact->name }}</span>
                    </a>
                @empty
                    <p class="p-4 text-sm text-slate-500">Start a conversation from someone's profile.</p>
                @endforelse
                <a href="{{ route('people.index') }}" class="block p-4 text-sm font-semibold text-fuchsia-700">Find people →</a>
            </aside>

            @if ($activeUser)
                <section class="flex min-h-[32rem] flex-col" data-chat data-updates-url="{{ route('messages.updates', $activeUser) }}" data-current-user="{{ auth()->id() }}">
                    <header class="flex items-center gap-3 border-b border-slate-100 p-4">
                        <x-avatar :user="$activeUser" />
                        <a href="{{ route('profile.show', $activeUser) }}" class="font-semibold text-slate-900">{{ $activeUser->name }}</a>
                    </header>
                    <div class="flex-1 space-y-3 overflow-y-auto p-4" data-chat-messages>
                        @foreach ($messages as $message)
                            <div class="flex {{ $message->sender_id === auth()->id() ? 'justify-end' : 'justify-start' }}" data-message-id="{{ $message->id }}">
                                <p class="max-w-[80%] whitespace-pre-wrap rounded-2xl px-4 py-2 text-sm {{ $message->sender_id === auth()->id() ? 'bg-fuchsia-600 text-white' : 'bg-slate-100 text-slate-800' }}">{{ $message->content }}</p>
                            </div>
                        @endforeach
                    </div>
                    <form action="{{ route('messages.store', $activeUser) }}" method="POST" class="flex gap-2 border-t border-slate-100 p-4" data-message-form>
                        @csrf
                        <label for="message-content" class="sr-only">Write a message</label>
                        <input id="message-content" name="content" maxlength="5000" required autocomplete="off" placeholder="Write a message…" class="min-w-0 flex-1 rounded-xl border-slate-300 focus:border-fuchsia-500 focus:ring-fuchsia-500">
                        <button class="rounded-xl bg-fuchsia-600 px-5 py-2 font-semibold text-white hover:bg-fuchsia-700">Send</button>
                    </form>
                </section>
            @else
                <section class="flex min-h-[32rem] flex-col items-center justify-center p-8 text-center">
                    <span class="text-4xl">✉</span>
                    <h2 class="mt-3 text-lg font-semibold text-slate-900">Your next conversation starts here</h2>
                    <p class="mt-1 max-w-sm text-sm text-slate-500">Choose a conversation or find someone new to message.</p>
                    <a href="{{ route('people.index') }}" class="mt-4 rounded-xl bg-fuchsia-600 px-5 py-2.5 text-sm font-semibold text-white">Find people</a>
                </section>
            @endif
        </div>
    </div>
</x-app-layout>
