<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Community;
use App\Models\Donation;
use App\Models\Post;
use App\Models\User;
use App\Notifications\CommunityApproved;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AdminControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_approving_a_pending_community_notifies_its_owner(): void
    {
        $owner = User::factory()->create();
        $admin = User::factory()->create();
        $admin->role = 1;
        $admin->save();
        $community = $this->createCommunity($owner, false);

        $response = $this->actingAs($admin)
            ->get(route('admin.approve', $community->id));

        $response->assertRedirect(route('admin'));

        $notification = $owner->notifications()->firstOrFail();
        $this->assertSame(CommunityApproved::class, $notification->type);
        $this->assertSame('community_approved', $notification->data['type']);
        $this->assertSame($community->id, $notification->data['community_id']);
        $this->assertDatabaseHas('communities', [
            'id' => $community->id,
            'is_reviewed' => true,
        ]);
    }

    public function test_approving_an_already_approved_community_does_not_send_another_notification(): void
    {
        $owner = User::factory()->create();
        $admin = User::factory()->create();
        $admin->role = 1;
        $admin->save();
        $community = $this->createCommunity($owner, true);

        $response = $this->actingAs($admin)
            ->get(route('admin.approve', $community->id));

        $response->assertRedirect(route('admin'));
        $this->assertSame(0, $owner->notifications()->count());
    }

    public function test_admin_can_delete_a_community_without_donations(): void
    {
        $owner = User::factory()->create();
        $admin = User::factory()->create();
        $admin->role = 1;
        $admin->save();
        $community = $this->createCommunity($owner, true);

        $response = $this->actingAs($admin)
            ->get(route('admin.delete', $community->id));

        $response->assertRedirect(route('admin'));
        $this->assertDatabaseMissing('communities', ['id' => $community->id]);
    }

    public function test_admin_can_delete_a_community_and_its_related_records(): void
    {
        $owner = User::factory()->create();
        $admin = User::factory()->create();
        $admin->role = 1;
        $admin->save();
        $community = $this->createCommunity($owner, true);
        $community->users()->attach($owner);

        $donation = new Donation;
        $donation->community_id = $community->id;
        $donation->amount = 5;
        $donation->save();

        $post = new Post;
        $post->community_id = $community->id;
        $post->user_id = $owner->id;
        $post->title = 'Cleanup update';
        $post->content = 'We cleaned the beach.';
        $post->save();

        $response = $this->actingAs($admin)
            ->get(route('admin.delete', $community->id));

        $response->assertRedirect(route('admin'));
        $this->assertDatabaseMissing('communities', ['id' => $community->id]);
        $this->assertDatabaseMissing('donations', ['id' => $donation->id]);
        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
        $this->assertDatabaseMissing('community_user', [
            'user_id' => $owner->id,
            'community_id' => $community->id,
        ]);
    }

    private function createCommunity(User $owner, bool $isReviewed): Community
    {
        $community = new Community;
        $community->user_id = $owner->id;
        $community->name = 'Ocean Protectors';
        $community->description = 'A group protecting the ocean.';
        $community->funding_purpose = 'Fund beach cleanups.';
        $community->goal = 100;
        $community->progress = 0;
        $community->is_reviewed = $isReviewed;
        $community->save();

        return $community;
    }
}
