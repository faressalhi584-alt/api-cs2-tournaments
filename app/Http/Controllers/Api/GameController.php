<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\GameResource;
use App\Models\Game;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class GameController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $games = Game::query()
            ->withCount('tournaments')
            ->orderBy('name')
            ->get();

        return GameResource::collection($games);
    }

    public function show(Game $game): GameResource
    {
        $game->loadCount('tournaments');

        return new GameResource($game);
    }
}
