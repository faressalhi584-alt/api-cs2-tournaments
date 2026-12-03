<?php

namespace Database\Seeders;

use App\Models\Game;
use Illuminate\Database\Seeder;

class GameSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ([
            ['name' => 'Counter-Strike 2', 'slug' => 'counter-strike-2'],
            ['name' => 'Valorant', 'slug' => 'valorant'],
            ['name' => 'Dota 2', 'slug' => 'dota-2'],
        ] as $game) {
            Game::query()->create($game);
        }
    }
}
