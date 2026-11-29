<?php

namespace App\Http\Controllers;

use App\Models\Story;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;

class StoryController extends Controller
{
    public function index(): View
    {
        $stories = Story::with('user')
            ->where('expires_at', '>', now())
            ->latest()
            ->get()
            ->groupBy('user_id');

        return view('stories.index', compact('stories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'caption' => ['nullable', 'string', 'max:280', 'required_without:image'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:10240'],
        ]);

        $imagePath = $request->file('image')?->store('stories', 'public');
        if ($request->hasFile('image') && $imagePath === false) {
            throw new RuntimeException('The story image could not be stored.');
        }

        Story::create([
            'user_id' => $request->user()->id,
            'caption' => $validated['caption'] ?? null,
            'media_path' => $imagePath,
            'expires_at' => now()->addHours(24),
        ]);

        return back()->with('success', 'Your story is up for 24 hours.');
    }

    public function destroy(Request $request, Story $story): RedirectResponse
    {
        abort_unless($story->user_id === $request->user()->id, 403);

        if ($story->media_path) {
            Storage::disk('public')->delete($story->media_path);
        }

        $story->delete();

        return back();
    }
}
