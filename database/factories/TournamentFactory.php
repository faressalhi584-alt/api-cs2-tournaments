<?php

namespace Database\Factories;

use App\Models\Game;
use App\Models\Tournament;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Tournament>
 */
class TournamentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $registrationDeadline = fake()->dateTimeBetween('+1 week', '+2 months');
        $startsAt = (clone $registrationDeadline)->modify('+'.fake()->numberBetween(1, 21).' days');

        return [
            'user_id' => User::factory(),
            'game_id' => Game::factory(),
            'title' => fake()->company().' Open Cup',
            'description' => fake()->paragraph(),
            'prize_pool' => fake()->randomFloat(2, 0, 100000),
            'max_teams' => fake()->randomElement([8, 16, 32, 64]),
            'registration_deadline' => $registrationDeadline->format('Y-m-d'),
            'starts_at' => $startsAt->format('Y-m-d'),
            'is_online' => fake()->boolean(80),
        ];
    }
}
