<?php

namespace Tests\Feature;

use App\Models\Message;
use App\Models\Post;
use App\Models\Story;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SocialFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_can_be_updated_with_a_bio_and_profile_photo(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user)->patch(route('profile.update'), [
            'name' => $user->name,
            'email' => $user->email,
            'bio' => 'Making small moments count.',
            'profile_photo' => UploadedFile::fake()->create('avatar.jpg', 100, 'image/jpeg'),
        ])->assertRedirect(route('profile.edit'))->assertSessionHasNoErrors();

        $user->refresh();
        $this->assertSame('Making small moments count.', $user->bio);
        Storage::disk('public')->assertExists($user->profile_photo_path);
    }

    public function test_people_can_be_searched_and_posts_can_be_discovered_by_vibe_and_hashtag(): void
    {
        $user = User::factory()->create();
        User::factory()->create(['name' => 'Nova Fields']);
        $post = Post::create([
            'user_id' => $user->id,
            'content' => 'A quiet day by the sea #slowdays',
            'vibe_tags' => ['Chill', 'Mindful'],
        ]);

        $this->actingAs($user)
            ->get(route('people.index', ['q' => 'Nova']))
            ->assertOk()
            ->assertSee('Nova Fields');
        $this->get(route('explore'))->assertOk()->assertSee('Chill');
        $this->get(route('hashtags.index'))->assertOk()->assertSee('slowdays');
        $this->get(route('hashtags.show', 'slowdays'))->assertOk()->assertSee($post->content);
        $this->get(route('feed'))->assertOk()->assertSee($post->content);
        $this->get(route('profile.show', $user))->assertOk()->assertSee($user->name);
    }

    public function test_posts_can_be_bookmarked_and_listed_on_the_saved_page(): void
    {
        $user = User::factory()->create();
        $post = Post::create(['user_id' => $user->id, 'content' => 'Save this thought']);

        $this->actingAs($user)
            ->post(route('bookmarks.toggle', $post))
            ->assertRedirect();

        $this->assertTrue($user->fresh()->bookmarks()->whereKey($post->id)->exists());
        $this->get(route('bookmarks.index'))->assertOk()->assertSee('Save this thought');
        $this->post(route('bookmarks.toggle', $post))->assertRedirect();
        $this->assertFalse($user->fresh()->bookmarks()->whereKey($post->id)->exists());
    }

    public function test_posts_can_be_created_with_vibe_tags(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('posts.store'), [
            'content' => 'A good day #weekend',
            'vibe_tags' => ['Chill', 'Inspired'],
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->assertSame(['Chill', 'Inspired'], Post::firstOrFail()->vibe_tags);
    }

    public function test_follow_and_like_activity_creates_notifications_and_likes_are_refreshed(): void
    {
        $actor = User::factory()->create();
        $author = User::factory()->create();
        $post = Post::create(['user_id' => $author->id, 'content' => 'A post to like']);

        $this->actingAs($actor)->post(route('follow.toggle', $author))->assertRedirect();
        $this->assertTrue($actor->fresh()->isFollowing($author));
        $this->assertSame(1, $author->fresh()->followers->count());
        $this->postJson(route('posts.like', $post))
            ->assertOk()
            ->assertJson(['liked' => true, 'likes_count' => 1]);
        $this->getJson(route('posts.likes.status', $post))
            ->assertOk()
            ->assertJson(['liked' => true, 'likes_count' => 1]);

        $this->assertDatabaseCount('notifications', 2);
        $this->get(route('notifications.index'))->assertOk()->assertSee($actor->name);
        $this->actingAs($author)->post(route('notifications.read-all'))->assertRedirect();
        $this->assertSame(0, $author->fresh()->unreadNotifications()->count());
    }

    public function test_stories_expire_after_a_day_and_messages_can_be_sent_and_polled(): void
    {
        Storage::fake('public');
        $sender = User::factory()->create();
        $recipient = User::factory()->create();

        $this->actingAs($sender)->post(route('stories.store'), [
            'caption' => 'A little update',
            'image' => UploadedFile::fake()->create('story.jpg', 100, 'image/jpeg'),
        ])->assertRedirect()->assertSessionHasNoErrors();
        $this->assertTrue(Story::firstOrFail()->expires_at->between(now()->addHours(23), now()->addHours(25)));
        $this->get(route('stories.index'))->assertOk()->assertSee('A little update');
        Story::create([
            'user_id' => $recipient->id,
            'caption' => 'This is old',
            'expires_at' => now()->subMinute(),
        ]);
        $this->get(route('stories.index'))->assertDontSee('This is old');

        $response = $this->postJson(route('messages.store', $recipient), ['content' => 'Hey there!'])
            ->assertCreated()
            ->assertJsonPath('content', 'Hey there!');
        $messageId = $response->json('id');
        $this->assertInstanceOf(Message::class, Message::findOrFail($messageId));
        $this->getJson(route('messages.updates', $recipient).'?after=0')
            ->assertOk()
            ->assertJsonFragment(['id' => $messageId, 'content' => 'Hey there!']);
        $this->get(route('messages.show', $recipient))->assertOk()->assertSee('Hey there!');
        $this->get(route('messages.index'))->assertOk()->assertSee($recipient->name);
    }
}
