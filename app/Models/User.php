<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'bio', 'profile_photo_path'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    public function posts() { return $this->hasMany(Post::class); }
    public function comments() { return $this->hasMany(Comment::class); }
    public function likes() { return $this->hasMany(Like::class); }
    public function followers() { return $this->belongsToMany(User::class, 'followers', 'following_id', 'follower_id')->withTimestamps(); }
    public function following() { return $this->belongsToMany(User::class, 'followers', 'follower_id', 'following_id')->withTimestamps(); }
    public function isFollowing(User $user): bool { return $this->following()->whereKey($user->id)->exists(); }
    public function bookmarks() { return $this->belongsToMany(Post::class, 'bookmarks')->withTimestamps(); }
    public function activeStories() { return $this->hasMany(Story::class)->where('expires_at', '>', now()); }
}
