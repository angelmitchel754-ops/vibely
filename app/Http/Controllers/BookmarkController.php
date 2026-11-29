<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookmarkController extends Controller
{
    public function index(Request $request): View
    {
        $posts = $request->user()->bookmarks()
            ->with(['user', 'likes', 'comments.user'])
            ->withCount('likes')
            ->latest('bookmarks.created_at')
            ->paginate(12);

        return view('bookmarks.index', compact('posts'));
    }

    public function toggle(Request $request, Post $post): RedirectResponse
    {
        $request->user()->bookmarks()->toggle($post->id);

        return back()->with('success', 'Saved posts updated.');
    }
}
