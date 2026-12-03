<?php

namespace Database\Seeders;

use App\Models\Animal;
use Illuminate\Database\Seeder;

class AnimalsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $animals = [
            [
                'name' => 'Big Fish',
                'value' => 1000,
                'image' => 'bigFish.png',
            ],
            [
                'name' => 'Medium Fish',
                'value' => 100,
                'image' => 'mediumFish.png',
            ],
            [
                'name' => 'Small Fish',
                'value' => 10,
                'image' => 'smallFish.png',
            ],
        ];

        foreach ($animals as $animal) {
            Animal::query()->updateOrCreate(
                ['name' => $animal['name']],
                ['value' => $animal['value'], 'image' => $animal['image']],
            );
        }
    }
}
