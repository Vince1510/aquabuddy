<?php

namespace Tests\Feature;

use App\Models\Community;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase;

class CommunityDetailsTest extends TestCase
{
    use RefreshDatabase;

    public function test_community_details_show_fundraising_information_members_purpose_and_badge(): void
    {
        $founder = User::factory()->create();
        $member = User::factory()->create();

        $community = new Community;
        $community->user_id = $founder->id;
        $community->name = 'Ocean Guardians';
        $community->description = 'A team protecting local sea life.';
        $community->funding_purpose = 'Funds will restore coral reefs and remove ocean waste.';
        $community->goal = 10000;
        $community->progress = 3500;
        $community->save();
        $community->users()->attach([$founder->id, $member->id]);

        $this->get(route('community.show', $community))
            ->assertOk()
            ->assertSeeText('Ocean Guardians')
            ->assertSee('More')
            ->assertSee('Less')
            ->assertSee('<details', false)
            ->assertSeeText('A team protecting local sea life.')
            ->assertSeeText('6.4M bottles')
            ->assertSeeText('2.2M bottles cleaned')
            ->assertSeeText('€3.500 raised toward €10.000 fundraising goal')
            ->assertSeeText('Every contribution helps')
            ->assertSeeText('2 people working toward this goal')
            ->assertSeeText('Funds will restore coral reefs and remove ocean waste.')
            ->assertSee('Ocean Guardians community badge')
            ->assertSee(route('community'))
            ->assertSeeInOrder([
                '2.2M bottles cleaned',
                'About this community',
                'A team protecting local sea life.',
                'More',
                'How funds will be used',
            ]);
    }

    public function test_new_communities_can_save_their_funding_purpose(): void
    {
        $founder = User::factory()->create();

        $this->actingAs($founder)
            ->get(route('community.create'))
            ->assertOk()
            ->assertSee('name="funding_purpose"', false);

        $this->actingAs($founder)
            ->post(route('community.store'), [
                'name' => 'Reef Restorers',
                'description' => 'A team restoring reef habitats.',
                'funding_purpose' => 'Funds will be used to plant coral.',
                'goal' => 5000,
            ])
            ->assertRedirect(route('community'));

        $this->assertDatabaseHas('communities', [
            'name' => 'Reef Restorers',
            'funding_purpose' => 'Funds will be used to plant coral.',
        ]);
    }

    public function test_donate_page_layers_the_contribution_preview_over_existing_donations(): void
    {
        $founder = User::factory()->create();

        $community = new Community;
        $community->user_id = $founder->id;
        $community->name = 'Ocean Guardians';
        $community->description = 'A team protecting local sea life.';
        $community->goal = 10000;
        $community->progress = 3500;
        $community->save();
        $community->users()->attach($founder->id);

        $this->get(route('community.donate', ['id' => $community->id]))
            ->assertOk()
            ->assertSee('data-current-progress="3500"', false)
            ->assertSee('data-goal="10000"', false)
            ->assertSee('id="contribution-percentage"', false)
            ->assertSeeText('Estimated impact so far: 2.2M bottles')
            ->assertSee('style="--progress-width: 35%;"', false)
            ->assertSee('enteredAmount / goal', false);
    }
}
