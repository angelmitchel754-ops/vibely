<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use App\Notifications\SocialActivityNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class MessageController extends Controller
{
    public function index(Request $request): View
    {
        $userId = $request->user()->id;
        $contactIds = Message::query()
            ->where('sender_id', $userId)
            ->orWhere('recipient_id', $userId)
            ->latest('id')
            ->limit(1000)
            ->get(['sender_id', 'recipient_id'])
            ->flatMap(fn (Message $message) => [$message->sender_id, $message->recipient_id])
            ->unique()
            ->reject(fn (int $id) => $id === $userId)
            ->values();

        $contacts = User::query()->whereIn('id', $contactIds)->orderBy('name')->get();

        return view('messages.index', ['contacts' => $contacts, 'activeUser' => null, 'messages' => collect()]);
    }

    public function show(Request $request, User $user): View
    {
        abort_if($request->user()->is($user), 404);
        $currentUser = $request->user();
        $messages = $this->conversation($currentUser, $user)
            ->with('sender')
            ->latest('id')
            ->limit(100)
            ->get()
            ->reverse()
            ->values();

        Message::query()
            ->where('sender_id', $user->id)
            ->where('recipient_id', $currentUser->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $contactIds = Message::query()
            ->where('sender_id', $currentUser->id)
            ->orWhere('recipient_id', $currentUser->id)
            ->latest('id')
            ->limit(1000)
            ->get(['sender_id', 'recipient_id'])
            ->flatMap(fn (Message $message) => [$message->sender_id, $message->recipient_id])
            ->push($user->id)
            ->unique()
            ->reject(fn (int $id) => $id === $currentUser->id)
            ->values();
        $contacts = User::query()->whereIn('id', $contactIds)->orderBy('name')->get();

        return view('messages.index', compact('contacts', 'user', 'messages') + ['activeUser' => $user]);
    }

    public function store(Request $request, User $user): RedirectResponse|JsonResponse
    {
        abort_if($request->user()->is($user), 404);
        $validated = $request->validate(['content' => ['required', 'string', 'max:5000']]);
        $message = Message::create([
            'sender_id' => $request->user()->id,
            'recipient_id' => $user->id,
            'content' => $validated['content'],
        ]);
        $message->load('sender');
        $user->notify(new SocialActivityNotification('message', $request->user()->id, $request->user()->name));

        if ($request->expectsJson()) {
            return response()->json($this->formatMessage($message), 201);
        }

        return redirect()->route('messages.show', $user);
    }

    public function updates(Request $request, User $user): JsonResponse
    {
        abort_if($request->user()->is($user), 404);
        $validated = $request->validate(['after' => ['nullable', 'integer', 'min:0']]);
        $messages = $this->conversation($request->user(), $user)
            ->with('sender')
            ->when($validated['after'] ?? null, fn ($query, $id) => $query->where('id', '>', $id))
            ->oldest('id')
            ->get()
            ->each(function (Message $message) use ($request): void {
                if ($message->recipient_id === $request->user()->id && $message->read_at === null) {
                    $message->update(['read_at' => now()]);
                }
            });

        return response()->json($messages->map(fn (Message $message) => $this->formatMessage($message)));
    }

    private function conversation(User $first, User $second)
    {
        return Message::query()
            ->where(function ($query) use ($first, $second): void {
                $query->where('sender_id', $first->id)->where('recipient_id', $second->id);
            })
            ->orWhere(function ($query) use ($first, $second): void {
                $query->where('sender_id', $second->id)->where('recipient_id', $first->id);
            });
    }

    private function formatMessage(Message $message): array
    {
        return [
            'id' => $message->id,
            'content' => $message->content,
            'sender_id' => $message->sender_id,
            'sender_name' => $message->sender->name,
            'created_at' => $message->created_at->toIso8601String(),
        ];
    }
}
