<?php

use App\Models\Game;
use App\Models\Region;
use App\Models\Tournament;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Sanctum\Sanctum;

function cs2TournamentPayload(Game $game, array $overrides = []): array
{
    return array_merge([
        'title' => 'Fares CS2 Open',
        'description' => 'A regional Counter-Strike 2 tournament.',
        'game_id' => $game->id,
        'prize_pool' => 1500,
        'max_teams' => 16,
        'registration_deadline' => now()->addDays(10)->toDateString(),
        'starts_at' => now()->addDays(20)->toDateString(),
        'is_online' => true,
    ], $overrides);
}

it('lists tournaments with pagination and loaded game and region data', function () {
    Tournament::factory()->count(2)->create();

    $this->getJson('/api/tournaments?per_page=1')
        ->assertOk()
        ->assertJsonStructure([
            'data' => [[
                'id',
                'title',
                'prize_pool',
                'game' => ['id', 'name', 'slug'],
                'regions',
            ]],
            'links' => ['first', 'last', 'prev', 'next'],
            'meta' => ['current_page', 'per_page', 'total'],
        ])
        ->assertJsonPath('meta.total', 2);
});

it('filters tournaments by the exact game slug', function () {
    $cs2 = Game::factory()->create(['name' => 'Counter-Strike 2', 'slug' => 'counter-strike-2']);
    $valorant = Game::factory()->create(['name' => 'Valorant', 'slug' => 'valorant']);
    $matchingTournament = Tournament::factory()->for($cs2)->create();
    Tournament::factory()->for($valorant)->create();

    $this->getJson('/api/tournaments?game=counter-strike-2')
        ->assertOk()
        ->assertJsonPath('meta.total', 1)
        ->assertJsonPath('data.0.id', $matchingTournament->id);
});

it('lists games with tournament counts and returns a JSON 404 for an unknown game', function () {
    $game = Game::factory()->create();
    Tournament::factory()->for($game)->create();

    $this->getJson('/api/games')
        ->assertOk()
        ->assertJsonPath('data.0.tournaments_count', 1);

    $this->getJson('/api/games/999999')
        ->assertNotFound()
        ->assertJsonStructure(['message']);
});

it('requires a bearer token to create a tournament', function () {
    $this->postJson('/api/tournaments', cs2TournamentPayload(Game::factory()->create()))
        ->assertUnauthorized();
});

it('rejects invalid credentials with a JSON 422 response', function () {
    User::factory()->create([
        'email' => 'captain@example.test',
        'password' => 'correct-password',
    ]);

    $this->postJson('/api/login', [
        'email' => 'captain@example.test',
        'password' => 'wrong-password',
    ])
        ->assertUnprocessable()
        ->assertJsonStructure(['message', 'errors' => ['email']]);
});

it('issues a bearer token for valid login credentials', function () {
    User::factory()->create([
        'email' => 'captain@example.test',
        'password' => 'correct-password',
    ]);

    $response = $this->postJson('/api/login', [
        'email' => 'captain@example.test',
        'password' => 'correct-password',
    ])->assertOk()
        ->assertJsonPath('token_type', 'Bearer')
        ->assertJsonPath('user.email', 'captain@example.test');

    expect($response->json('token'))->toBeString()->not->toBeEmpty();
});

it('creates a tournament for the authenticated user and syncs regions', function () {
    $organizer = User::factory()->create();
    $game = Game::factory()->create();
    $regions = Region::factory()->count(2)->create();
    Sanctum::actingAs($organizer);

    $this->postJson('/api/tournaments', cs2TournamentPayload($game, [
        'region_ids' => $regions->modelKeys(),
    ]))
        ->assertCreated()
        ->assertJsonPath('data.title', 'Fares CS2 Open')
        ->assertJsonPath('data.organizer', $organizer->name)
        ->assertJsonCount(2, 'data.regions');

    $tournament = Tournament::query()->where('title', 'Fares CS2 Open')->firstOrFail();
    $this->assertSame($organizer->id, $tournament->user_id);
    $this->assertDatabaseHas('region_tournament', [
        'tournament_id' => $tournament->id,
        'region_id' => $regions[0]->id,
    ]);
});

it('returns 422 for an invalid tournament payload', function () {
    Sanctum::actingAs(User::factory()->create());

    $this->postJson('/api/tournaments', [
        'title' => '',
        'prize_pool' => -1,
        'max_teams' => 1,
    ])
        ->assertUnprocessable()
        ->assertJsonStructure(['errors' => ['title', 'game_id', 'prize_pool', 'max_teams']]);
});

it('prevents a different user from updating a tournament', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $tournament = Tournament::factory()->for($owner)->create();
    $game = Game::query()->findOrFail($tournament->game_id);
    Sanctum::actingAs($otherUser);

    $this->putJson(
        "/api/tournaments/{$tournament->id}",
        cs2TournamentPayload($game)
    )->assertForbidden();
});

it('lets the owner update and delete their tournament', function () {
    $owner = User::factory()->create();
    $tournament = Tournament::factory()->for($owner)->create();
    $game = Game::query()->findOrFail($tournament->game_id);
    Sanctum::actingAs($owner);

    $this->putJson(
        "/api/tournaments/{$tournament->id}",
        cs2TournamentPayload($game, ['title' => 'Updated CS2 Open'])
    )
        ->assertOk()
        ->assertJsonPath('data.title', 'Updated CS2 Open');

    $this->deleteJson("/api/tournaments/{$tournament->id}")
        ->assertNoContent();

    $this->assertDatabaseMissing('tournaments', ['id' => $tournament->id]);
});

it('revokes the current bearer token on logout', function () {
    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;

    $this->withToken($token)
        ->postJson('/api/logout')
        ->assertNoContent();

    Auth::forgetGuards();

    $this->withToken($token)
        ->getJson('/api/user')
        ->assertUnauthorized();
});
