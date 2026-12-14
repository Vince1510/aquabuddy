<?php

namespace Database\Seeders;

use App\Models\Community;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CommunitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        for ($i = 0; $i < 9; $i++) {
            $goal = rand(1000, 10000);
            Community::query()->updateOrCreate(

                ['name' => str()->random(5)],
                [
                    'user_id' => 1,
                    'description' => 'this is a fake community created by the database seeder',
                    'goal' => $goal,
                    'progress' => $goal - rand(0, $goal)
                ]
            );
        }
    }
}
