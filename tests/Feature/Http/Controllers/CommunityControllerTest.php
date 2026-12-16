<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Community;
use App\Models\User;
use App\Notifications\CommunityNeedsApproval;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CommunityControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_community_browser_displays_creation_success_message(): void
    {
        $response = $this->withSession([
            'success' => 'Your community was created successfully. An admin will review it before it appears in the community browser.',
        ])->get(route('community'));

        $response->assertOk()
            ->assertSee('Your community was created successfully. An admin will review it before it appears in the community browser.');
    }

    public function test_profile_photo_is_stored_when_a_community_is_created(): void
    {
        Storage::fake('public');

        $response = $this->actingAs(User::factory()->create())
            ->post(route('community.store'), [
                'name' => 'Ocean Protectors',
                'description' => 'A group protecting the ocean.',
                'funding_purpose' => 'Fund beach cleanups.',
                'goal' => 100,
                'image' => UploadedFile::fake()->image('banner.png'),
                'profile_image' => UploadedFile::fake()->image('profile.png'),
            ]);

        $response->assertRedirect(route('community'));

        $community = Community::query()->where('name', 'Ocean Protectors')->firstOrFail();
        $this->assertDatabaseHas('communities', [
            'id' => $community->id,
            'profile_image' => $community->profile_image,
        ]);
        Storage::disk('public')->assertExists($community->profile_image);
    }

    public function test_community_can_be_created_without_an_optional_profile_photo(): void
    {
        Storage::fake('public');

        $response = $this->actingAs(User::factory()->create())
            ->post(route('community.store'), [
                'name' => 'Ocean Protectors',
                'description' => 'A group protecting the ocean.',
                'funding_purpose' => 'Fund beach cleanups.',
                'goal' => 100,
                'image' => UploadedFile::fake()->image('banner.png'),
            ]);

        $response->assertRedirect(route('community'));
        $this->assertDatabaseHas('communities', [
            'name' => 'Ocean Protectors',
            'profile_image' => null,
        ]);
    }

    public function test_non_image_profile_photo_is_rejected(): void
    {
        Storage::fake('public');

        $response = $this->actingAs(User::factory()->create())
            ->post(route('community.store'), [
                'name' => 'Ocean Protectors',
                'description' => 'A group protecting the ocean.',
                'funding_purpose' => 'Fund beach cleanups.',
                'goal' => 100,
                'image' => UploadedFile::fake()->image('banner.png'),
                'profile_image' => UploadedFile::fake()->create('profile.txt', 1, 'text/plain'),
            ]);

        $response->assertSessionHasErrors('profile_image');
        $this->assertDatabaseMissing('communities', ['name' => 'Ocean Protectors']);
    }

    public function test_member_can_leave_a_community(): void
    {
        $user = User::factory()->create();
        $community = new Community;
        $community->user_id = $user->id;
        $community->name = 'Ocean Protectors';
        $community->description = 'A group protecting the ocean.';
        $community->funding_purpose = 'Fund beach cleanups.';
        $community->goal = 100;
        $community->progress = 0;
        $community->is_reviewed = true;
        $community->save();
        $community->users()->attach($user);

        $response = $this->actingAs($user)
            ->post(route('community.leave'), ['community_id' => $community->id]);

        $response->assertRedirect(route('community.show', $community->id));
        $this->assertDatabaseMissing('community_user', [
            'user_id' => $user->id,
            'community_id' => $community->id,
        ]);
    }

    public function test_new_community_notifies_all_administrators_that_approval_is_required(): void
    {
        Storage::fake('public');
        $firstAdmin = User::factory()->create();
        $firstAdmin->role = 1;
        $firstAdmin->save();
        $secondAdmin = User::factory()->create();
        $secondAdmin->role = 1;
        $secondAdmin->save();
        $owner = User::factory()->create();

        $response = $this->actingAs($owner)
            ->post(route('community.store'), [
                'name' => 'Ocean Protectors',
                'description' => 'A group protecting the ocean.',
                'funding_purpose' => 'Fund beach cleanups.',
                'goal' => 100,
                'image' => UploadedFile::fake()->image('banner.png'),
            ]);

        $response->assertRedirect(route('community'));
        $response->assertSessionHas(
            'success',
            'Your community was created successfully. An admin will review it before it appears in the community browser.',
        );

        foreach ([$firstAdmin, $secondAdmin] as $admin) {
            $notification = $admin->notifications()->firstOrFail();
            $this->assertSame(CommunityNeedsApproval::class, $notification->type);
            $this->assertSame('community_needs_approval', $notification->data['type']);
            $this->assertSame('Ocean Protectors', $notification->data['community_name']);
        }

        $this->assertSame(0, $owner->notifications()->count());
    }
}
