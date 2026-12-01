<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_guest_homepage_displays_the_desktop_navigation(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('AquaBuddy')
            ->assertSee('Community')
            ->assertSee('Contact')
            ->assertSee('About us')
            ->assertSee('Donate Now')
            ->assertSee('Log in')
            ->assertSee('Register')
            ->assertSee('href="'.route('login').'"', false)
            ->assertSee('href="'.route('register').'"', false)
            ->assertDontSee("Let's get started")
            ->assertDontSee('Deploy now');
    }
}
