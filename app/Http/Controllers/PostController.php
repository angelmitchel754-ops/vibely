<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Like;
use App\Models\Post;
use App\Notifications\SocialActivityNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;

class PostController extends Controller
{
    private const VIBE_TAGS = [
        'Chill', 'Creative', 'Cozy', 'Bold', 'Joyful',
        'Inspired', 'Adventure', 'Foodie', 'Music', 'Mindful',
    ];

    public function index(): View
    {
        $posts = Post::with(['user', 'likes', 'comments.user'])
            ->withCount('likes')
            ->latest()
            ->paginate(12);

        return view('feed', ['posts' => $posts, 'vibeTags' => self::VIBE_TAGS]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'content' => ['nullable', 'string', 'max:2200', 'required_without:image'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:10240'],
            'vibe_tags' => ['nullable', 'array', 'max:5'],
            'vibe_tags.*' => ['string', 'distinct', 'in:'.implode(',', self::VIBE_TAGS)],
        ]);

        $imagePath = $request->file('image')?->store('posts', 'public');
        if ($request->hasFile('image') && $imagePath === false) {
            throw new RuntimeException('The post image could not be stored.');
        }

        Post::create([
            'user_id' => $request->user()->id,
            'content' => $validated['content'] ?? '',
            'image' => $imagePath,
            'vibe_tags' => $validated['vibe_tags'] ?? [],
        ]);

        return back()->with('success', 'Your post is live.');
    }

    public function like(Request $request, Post $post): JsonResponse|RedirectResponse
    {
        $user = $request->user();
        $like = Like::query()->where('user_id', $user->id)->where('post_id', $post->id)->first();

        if ($like) {
            $like->delete();
            $liked = false;
        } else {
            Like::create(['user_id' => $user->id, 'post_id' => $post->id]);
            $liked = true;

            if ($post->user_id !== $user->id) {
                $post->user->notify(new SocialActivityNotification('like', $user->id, $user->name, $post->id));
            }
        }

        $count = $post->likes()->count();

        if ($request->expectsJson()) {
            return response()->json(['liked' => $liked, 'likes_count' => $count]);
        }

        return back();
    }

    public function likeStatus(Request $request, Post $post): JsonResponse
    {
        return response()->json([
            'liked' => $post->likes()->where('user_id', $request->user()->id)->exists(),
            'likes_count' => $post->likes()->count(),
        ]);
    }

    public function comment(Request $request, Post $post): RedirectResponse
    {
        $validated = $request->validate(['content' => ['required', 'string', 'max:1000']]);
        $user = $request->user();

        Comment::create([
            'user_id' => $user->id,
            'post_id' => $post->id,
            'content' => $validated['content'],
        ]);

        if ($post->user_id !== $user->id) {
            $post->user->notify(new SocialActivityNotification('comment', $user->id, $user->name, $post->id));
        }

        return back();
    }

    public function destroy(Request $request, Post $post): RedirectResponse
    {
        abort_unless($post->user_id === $request->user()->id, 403);

        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }

        $post->delete();

        return back()->with('success', 'Post deleted.');
    }
}
