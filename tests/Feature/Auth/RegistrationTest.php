<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_registration_form_restores_old_values_but_not_passwords(): void
    {
        $this->from('/register')->post('/register', [
            'name' => 'Previous User',
            'email' => 'invalid-email',
            'password' => 'password',
            'password_confirmation' => 'different',
        ])->assertRedirect('/register');

        $this->get('/register')
            ->assertOk()
            ->assertSee('value="Previous User"', false)
            ->assertSee('value="invalid-email"', false)
            ->assertDontSee('value="password"', false)
            ->assertDontSee('value="different"', false);
    }
}
