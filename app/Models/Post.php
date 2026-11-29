<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Post extends Model {
    protected $fillable = ['user_id', 'content', 'image', 'vibe_tags'];
    public function user() { return $this->belongsTo(User::class); }
    public function comments() { return $this->hasMany(Comment::class); }
    public function likes() { return $this->hasMany(Like::class); }

    protected function casts(): array
    {
        return ['vibe_tags' => 'array'];
    }

    public function bookmarkedBy() { return $this->belongsToMany(User::class, 'bookmarks')->withTimestamps(); }
}
