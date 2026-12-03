<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Fares Salhi',
            'email' => 'fares@example.test',
            'password' => Hash::make('password'),
        ]);

        User::factory()->create([
            'name' => 'Tournament Organizer',
            'email' => 'organizer@example.test',
            'password' => Hash::make('password'),
        ]);

        $this->call([
            GameSeeder::class,
            RegionSeeder::class,
            TournamentSeeder::class,
        ]);
    }
}
