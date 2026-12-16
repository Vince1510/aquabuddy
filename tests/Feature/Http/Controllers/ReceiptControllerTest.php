<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Donation;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class ReceiptControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_receipt_uses_the_shared_navigation_and_print_layout(): void
    {
        $user = User::factory()->create();
        $donation = Donation::query()->create([
            'user_id' => $user->id,
            'amount' => 25,
            'monthly' => false,
        ]);

        $response = $this->actingAs($user)->get(route('receipt', $donation));

        $response->assertOk()
            ->assertSee('<nav', false)
            ->assertSee('Community')
            ->assertSee('Donation receipt')
            ->assertSee('Save as PDF')
            ->assertSee('print:hidden', false);
    }

    public function test_receipt_url_without_a_donation_id_redirects_to_donation_history(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/receipt/')
            ->assertRedirect(route('profile.history'));
    }

    public function test_donation_overview_uses_the_shared_navigation(): void
    {
        $response = $this->get(route('overview'));

        $response->assertOk()
            ->assertSee('<nav', false)
            ->assertSee('Community')
            ->assertSee('Choose a calendar year');
    }

    public function test_selected_year_displays_donations_in_the_printable_overview(): void
    {
        $user = User::factory()->create();
        $year = now()->format('Y');

        Donation::query()->create([
            'user_id' => $user->id,
            'amount' => 25,
            'monthly' => true,
        ]);

        $response = $this->actingAs($user)->get(route('overview').'?year='.$year);

        $response->assertOk()
            ->assertSee('Your donations in '.$year)
            ->assertSee('€25,00')
            ->assertSee('Monthly')
            ->assertSee('Save as PDF');
    }
}
