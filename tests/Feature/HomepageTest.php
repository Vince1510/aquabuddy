<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\TestCase;

class HomepageTest extends TestCase
{
    public function test_homepage_renders_and_links_to_existing_pages(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('<html lang="en">', false)
            ->assertSeeText('The ocean connects us.')
            ->assertSee(route('donate'))
            ->assertSee(route('community'))
            ->assertSee(route('aquarium'))
            ->assertSee(route('about'))
            ->assertSee(route('contact'))
            ->assertSeeText('Example donation progress')
            ->assertSeeText('€5,000 raised')
            ->assertSeeText('€10,000 goal')
            ->assertSee('aria-valuenow="50"', false)
            ->assertDontSeeText('Team Plastic');
    }
}
