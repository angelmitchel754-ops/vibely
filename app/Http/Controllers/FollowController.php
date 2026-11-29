<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Notifications\SocialActivityNotification;
use Illuminate\Http\RedirectResponse;

class FollowController extends Controller
{
    public function toggle(User $user): RedirectResponse
    {
        $actor = request()->user();
        abort_if($actor->is($user), 403);

        $changes = $actor->following()->toggle($user->id);
        if ($changes['attached'] !== []) {
            $user->notify(new SocialActivityNotification('follow', $actor->id, $actor->name));
        }

        return back();
    }
}