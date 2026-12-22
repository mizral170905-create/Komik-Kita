<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Notifications\Notification;

class NewLikeNotification extends Notification
{
    public function __construct(
        public User $actor,
        public string $message,
        public string $url,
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
            'type' => 'like',
            'message' => $this->message,
            'url' => $this->url,
            'actor' => [
                'name' => $this->actor->name,
                'username' => $this->actor->username,
                'avatar_url' => $this->actor->avatar_url,
            ],
        ];
    }
}
