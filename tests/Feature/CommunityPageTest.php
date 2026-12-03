<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\TestCase;

class CommunityPageTest extends TestCase
{
    public function test_community_browser_shows_hardcoded_teams(): void
    {
        $this->get(route('community'))
            ->assertOk()
            ->assertSeeText('Community Browser')
            ->assertSeeText('Team Plastic')
            ->assertSeeText('Team Turtle')
            ->assertSeeText('Clear the bottles')
            ->assertSee(route('community.show', 'team-plastic'));
    }

    public function test_visiting_and_joining_a_community_shows_the_member_view(): void
    {
        $this->get(route('community.show', 'team-plastic'))
            ->assertOk()
            ->assertSeeText('About this team')
            ->assertSeeText('Join Team');

        $this->post(route('community.demo-join', 'team-plastic'))
            ->assertRedirect(route('community.show', 'team-plastic'))
            ->assertSessionHas('joined_communities', ['team-plastic']);

        $this->get(route('community.show', 'team-plastic'))
            ->assertOk()
            ->assertSeeText('You support €15 per month')
            ->assertSeeText('You')
            ->assertDontSeeText('Join this community');
    }

    public function test_unknown_community_returns_not_found(): void
    {
        $this->get(route('community.show', 'unknown-team'))
            ->assertNotFound();
    }
}
