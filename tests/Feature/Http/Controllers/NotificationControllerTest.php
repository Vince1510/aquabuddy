<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\User;
use App\Notifications\CommunityApproved;
use App\Notifications\CommunityNeedsApproval;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class NotificationControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_user_can_view_notifications_and_unread_count(): void
    {
        $user = User::factory()->create();
        $user->notify(new CommunityNeedsApproval(42, 'Sea Turtle Rescue'));

        $response = $this->actingAs($user)->get(route('notifications.index'));

        $response->assertOk()
            ->assertSee('Community "Sea Turtle Rescue" needs approval.')
            ->assertSee('1 unread notifications');
    }

    public function test_user_can_open_and_mark_their_approval_notification_as_read(): void
    {
        $user = User::factory()->create();
        $user->notify(new CommunityApproved(42, 'Sea Turtle Rescue'));
        $notification = $user->notifications()->firstOrFail();

        $response = $this->actingAs($user)
            ->post(route('notifications.read', $notification->id));

        $response->assertRedirect(route('community.show', 42));
        $this->assertNotNull($notification->fresh()->read_at);
    }

    public function test_user_cannot_open_another_users_notification(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $owner->notify(new CommunityApproved(42, 'Sea Turtle Rescue'));
        $notification = $owner->notifications()->firstOrFail();

        $response = $this->actingAs($otherUser)
            ->post(route('notifications.read', $notification->id));

        $response->assertNotFound();
        $this->assertNull($notification->fresh()->read_at);
    }
}
