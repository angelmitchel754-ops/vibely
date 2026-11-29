<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SocialNotificationController extends Controller
{
    public function index(Request $request): View
    {
        $notifications = $request->user()->notifications()->latest()->paginate(25);
        $actorIds = $notifications->getCollection()
            ->map(fn ($notification) => $notification->data['actor_id'] ?? null)
            ->filter()
            ->unique();
        $actors = User::query()->whereIn('id', $actorIds)->get()->keyBy('id');

        return view('notifications.index', compact('notifications', 'actors'));
    }

    public function readAll(Request $request): RedirectResponse
    {
        $request->user()->unreadNotifications()->update(['read_at' => now()]);

        return back();
    }
}
