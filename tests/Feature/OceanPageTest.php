<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AnimalsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Support\Facades\DB;

class OceanPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_donations_unlock_the_matching_fish_in_the_ocean(): void
    {
        $this->seed(AnimalsSeeder::class);
        $user = User::factory()->create();

        DB::table('donations')->insert([
            'user_id' => $user->id,
            'amount' => 1110,
            'monthly' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->actingAs($user)
            ->get(route('ocean'))
            ->assertOk();

        $content = $response->getContent();

        $this->assertSame(1, substr_count($content, 'alt="Big Fish"'));
        $this->assertSame(1, substr_count($content, 'alt="Medium Fish"'));
        $this->assertSame(1, substr_count($content, 'alt="Small Fish"'));
    }

    public function test_empty_ocean_shows_a_donation_prompt_without_fish(): void
    {
        $this->seed(AnimalsSeeder::class);

        $this->get(route('ocean'))
            ->assertOk()
            ->assertSeeText('Donate to earn your first fish.')
            ->assertDontSee('data-animal', false);
    }
}
