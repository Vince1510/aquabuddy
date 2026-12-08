<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase;

class AnimalsPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_animals_page_shows_seeded_fish_and_their_images(): void
    {
        $this->seed();

        $this->actingAs(User::factory()->create())
            ->get(route('animals'))
            ->assertOk()
            ->assertSeeText('Big Fish')
            ->assertSeeText('Medium Fish')
            ->assertSeeText('Small Fish')
            ->assertSee(asset('bigFish.png'))
            ->assertSee(asset('mediumFish.png'))
            ->assertSee(asset('smallFish.png'));
    }
}
