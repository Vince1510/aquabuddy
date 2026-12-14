<?php

namespace Tests\Feature;

use App\Models\Animal;
use Database\Seeders\AnimalsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase;

class DonateControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_selected_animal_id_is_available_on_donation_success_page(): void
    {
        $this->seed(AnimalsSeeder::class);
        $animal = Animal::query()->where('name', 'Small Fish')->firstOrFail();

        $this->post(route('donate.store'), [
            'amount' => 15,
            'duration' => 'oneTime',
        ])
            ->assertRedirect(route('donate.success'))
            ->assertSessionHas('animalId', $animal->getKey());

        $this->get(route('donate.success'))
            ->assertOk()
            ->assertViewHas('animalId', $animal->getKey());
    }
}
