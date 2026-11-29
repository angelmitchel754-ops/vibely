<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookmarkController;
use App\Http\Controllers\DiscoveryController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\SocialNotificationController;
use App\Http\Controllers\StoryController;
use App\Http\Controllers\PostController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile/{user}', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/feed', [PostController::class, 'index'])->name('feed');
    Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
    Route::post('/posts/{post}/like', [PostController::class, 'like'])->name('posts.like');
    Route::get('/posts/{post}/likes', [PostController::class, 'likeStatus'])->name('posts.likes.status');
    Route::post('/posts/{post}/comment', [PostController::class, 'comment'])->name('posts.comment');
    Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');
    Route::post('/posts/{post}/bookmark', [BookmarkController::class, 'toggle'])->name('bookmarks.toggle');

    Route::post('/follow/{user}', [FollowController::class, 'toggle'])->name('follow.toggle');
    Route::get('/people', [DiscoveryController::class, 'people'])->name('people.index');
    Route::get('/explore', [DiscoveryController::class, 'explore'])->name('explore');
    Route::get('/hashtags', [DiscoveryController::class, 'hashtags'])->name('hashtags.index');
    Route::get('/hashtags/{tag}', [DiscoveryController::class, 'hashtag'])
        ->where('tag', '[A-Za-z0-9_]{1,50}')
        ->name('hashtags.show');
    Route::get('/saved', [BookmarkController::class, 'index'])->name('bookmarks.index');

    Route::get('/notifications', [SocialNotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read-all', [SocialNotificationController::class, 'readAll'])->name('notifications.read-all');

    Route::get('/stories', [StoryController::class, 'index'])->name('stories.index');
    Route::post('/stories', [StoryController::class, 'store'])->name('stories.store');
    Route::delete('/stories/{story}', [StoryController::class, 'destroy'])->name('stories.destroy');

    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/{user}', [MessageController::class, 'show'])->name('messages.show');
    Route::post('/messages/{user}', [MessageController::class, 'store'])->name('messages.store');
    Route::get('/messages/{user}/updates', [MessageController::class, 'updates'])->name('messages.updates');
});

require __DIR__.'/auth.php';
