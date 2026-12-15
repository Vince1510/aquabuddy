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
                'name' => 'Sardine',
                'value' => 1,
                'image' => 'animals/sardine.png',
            ],
            [
                'name' => 'Flounder',
                'value' => 2,
                'image' => 'animals/flounder.png',
            ],
            [
                'name' => 'Eel',
                'value' => 3,
                'image' => 'animals/eel.png',
            ],
            [
                'name' => 'Piranha',
                'value' => 4,
                'image' => 'animals/piranha.png',
            ],
            [
                'name' => 'Electric ray',
                'value' => 5,
                'image' => 'animals/electric_ray.png',
            ],
            [
                'name' => 'Crab',
                'value' => 7,
                'image' => 'animals/crab.png',
            ],
            [
                'name' => 'Angelfish',
                'value' => 9,
                'image' => 'animals/angelfish.png',
            ],
            [
                'name' => 'Shark',
                'value' => 10,
                'image' => 'animals/shark.png',
            ],
            [
                'name' => 'Swordfish',
                'value' => 12,
                'image' => 'animals/swordfish.png',
            ],
            [
                'name' => 'Clownfish',
                'value' => 14,
                'image' => 'animals/clownfish.png',
            ],
            [
                'name' => 'Dolphin',
                'value' => 15,
                'image' => 'animals/dolphin.png',
            ],
            [
                'name' => 'Electric eel',
                'value' => 17,
                'image' => 'animals/lightning.png',
            ],
            [
                'name' => 'Stingray',
                'value' => 19,
                'image' => 'animals/stingray.png',
            ],
            [
                'name' => 'Blue whale',
                'value' => 20,
                'image' => 'animals/whale.png',
            ],
            [
                'name' => 'Pufferfish',
                'value' => 22,
                'image' => 'animals/pufferfish.png',
            ],
            [
                'name' => 'Hammerhead shark',
                'value' => 24,
                'image' => 'animals/hammerhead.png',
            ],
            [
                'name' => 'Jellyfish',
                'value' => 25,
                'image' => 'animals/jellyfish.png',
            ],
            [
                'name' => 'Manta ray',
                'value' => 27,
                'image' => 'animals/manta.png',
            ],
            [
                'name' => ' Squid',
                'value' => 29,
                'image' => 'animals/squid.png',
            ],
            [
                'name' => 'Turtle',
                'value' => 30,
                'image' => 'animals/turtle.png',
            ],
            [
                'name' => 'Sunfish',
                'value' => 32,
                'image' => 'animals/sunfish.png',
            ],
            [
                'name' => 'Octopus',
                'value' => 34,
                'image' => 'animals/octopus.png',
            ],
            [
                'name' => 'Orca',
                'value' => 35,
                'image' => 'animals/orca.png',
            ],
            [
                'name' => 'Anglerfish',
                'value' => 37,
                'image' => 'animals/anglerfish.png',
            ],
            [
                'name' => 'Lionfish',
                'value' => 39,
                'image' => 'animals/lionfish.png',
            ],
            [
                'name' => 'Seahorse',
                'value' => 40,
                'image' => 'animals/seahorse.png',
            ],
            [
                'name' => 'Oarfish',
                'value' => 42,
                'image' => 'animals/oarfish.png',
            ],
            [
                'name' => 'Seadragon',
                'value' => 44,
                'image' => 'animals/seadragon.png',
            ],
            [
                'name' => 'Siamese fighting fish',
                'value' => 45,
                'image' => 'animals/beta.png',
            ],
            [
                'name' => 'Mandarin',
                'value' => 47,
                'image' => 'animals/mandarin.png',
            ],
            [
                'name' => 'Axolotl',
                'value' => 49,
                'image' => 'animals/axolotl.png',
            ],
            [
                'name' => 'Golden fish',
                'value' => 50,
                'image' => 'animals/goldfish.png',
            ]

        ];

        foreach ($animals as $animal) {
            Animal::query()->updateOrCreate(
                ['name' => $animal['name']],
                ['value' => $animal['value'], 'image' => $animal['image']],
            );
        }
    }
}
