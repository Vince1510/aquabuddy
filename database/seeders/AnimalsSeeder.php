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
        Animal::query()->insert([
            [
                'name' => 'Big Fish',
                'value' => 1000,
                'image' => 'bigFish.png',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Medium Fish',
                'value' => 100,
                'image' => 'mediumFish.png',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Small Fish',
                'value' => 10,
                'image' => 'smallFish.png',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
