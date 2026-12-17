<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

class CommunityNeedsApproval extends Notification
{
    public function __construct(
        public int $communityId,
        public string $communityName,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'type' => 'community_needs_approval',
            'community_id' => $this->communityId,
            'community_name' => $this->communityName,
            'message' => "Community \"{$this->communityName}\" needs approval.",
        ];
    }
}
