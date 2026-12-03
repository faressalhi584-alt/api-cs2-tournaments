<?php

namespace Database\Seeders;

use App\Models\Game;
use App\Models\Region;
use App\Models\Tournament;
use App\Models\User;
use Illuminate\Database\Seeder;

class TournamentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::query()->get();
        $games = Game::query()->get();
        $regions = Region::query()->get();

        Tournament::factory()
            ->count(20)
            ->sequence(fn ($sequence) => [
                'user_id' => $users[$sequence->index % $users->count()]->id,
                'game_id' => $games[$sequence->index % $games->count()]->id,
            ])
            ->create()
            ->each(fn (Tournament $tournament) => $tournament
                ->regions()
                ->attach($regions->random(fake()->numberBetween(1, 3))->modelKeys()));
    }
}
