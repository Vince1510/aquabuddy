<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\TestCase;

class ComponentsPageTest extends TestCase
{
    public function test_components_page_renders_team_card_without_community_data(): void
    {
        $this->get('/components')
            ->assertOk()
            ->assertSeeText('Team')
            ->assertSeeText('0.0 bottles to clean up')
            ->assertSeeText('Fundraising target: €0');
    }
}
