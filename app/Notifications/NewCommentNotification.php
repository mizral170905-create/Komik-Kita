<?php

namespace App\Notifications;

use App\Models\Comment;
use App\Models\User;
use Illuminate\Notifications\Notification;

class NewCommentNotification extends Notification
{
    public function __construct(
        public User $actor,
        public Comment $comment,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'comment',
            'message' => "{$this->actor->name} mengomentari komik kamu.",
            'url' => route('comics.show', $this->comment->comic->slug),
            'actor' => [
                'name' => $this->actor->name,
                'username' => $this->actor->username,
                'avatar_url' => $this->actor->avatar_url,
            ],
        ];
    }
}
