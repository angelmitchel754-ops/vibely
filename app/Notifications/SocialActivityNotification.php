<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class SocialActivityNotification extends Notification
{
    use Queueable;

    public function __construct(
        public string $activity,
        public int $actorId,
        public string $actorName,
        public ?int $postId = null,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'activity' => $this->activity,
            'actor_id' => $this->actorId,
            'actor_name' => $this->actorName,
            'post_id' => $this->postId,
        ];
    }
}
