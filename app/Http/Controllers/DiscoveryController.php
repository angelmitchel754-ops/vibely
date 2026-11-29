<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class DiscoveryController extends Controller
{
    public function people(Request $request): View
    {
        $term = trim((string) $request->query('q', ''));
        $people = User::query()
            ->whereKeyNot($request->user()->id)
            ->when($term !== '', fn ($query) => $query->where('name', 'like', '%'.str_replace(['%', '_'], '', $term).'%'))
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('people.index', compact('people', 'term'));
    }

    public function explore(): View
    {
        $posts = Post::with(['user', 'likes', 'comments.user'])
            ->withCount(['likes', 'comments'])
            ->orderByRaw('(likes_count * 2 + comments_count) DESC')
            ->latest()
            ->paginate(18);

        return view('explore.index', compact('posts'));
    }

    public function hashtags(): View
    {
        return view('hashtags.index', ['hashtags' => $this->trendingHashtags()]);
    }

    public function hashtag(string $tag): View
    {
        $slug = strtolower($tag);
        $posts = Post::with(['user', 'likes', 'comments.user'])
            ->where('content', 'like', '%#'.$slug.'%')
            ->latest()
            ->get()
            ->filter(fn (Post $post) => preg_match('/(?<![\pL\pN_])#'.preg_quote($slug, '/').'(?![\pL\pN_])/iu', $post->content) === 1);

        return view('hashtags.show', ['tag' => $slug, 'posts' => $posts]);
    }

    private function trendingHashtags(): Collection
    {
        $counts = [];
        Post::query()->where('content', 'like', '%#%')->latest()->limit(1000)->pluck('content')->each(
            function (string $content) use (&$counts): void {
                preg_match_all('/(?<![\pL\pN_])#([\pL\pN_]{1,50})/u', $content, $matches);
                foreach ($matches[1] as $tag) {
                    $key = mb_strtolower($tag);
                    $counts[$key] = ($counts[$key] ?? 0) + 1;
                }
            }
        );

        arsort($counts);

        return collect($counts)->take(30);
    }
}
