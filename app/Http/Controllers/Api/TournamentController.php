<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndexTournamentRequest;
use App\Http\Requests\StoreTournamentRequest;
use App\Http\Requests\UpdateTournamentRequest;
use App\Http\Resources\TournamentResource;
use App\Models\Tournament;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;

class TournamentController extends Controller
{
    public function index(IndexTournamentRequest $request): AnonymousResourceCollection
    {
        $query = Tournament::query()
            ->with(['user', 'game', 'regions'])
            ->latest('id');

        $game = $request->validated('game');

        if (is_string($game)) {
            $query->whereRelation('game', 'slug', $game);
        }

        $perPage = (int) ($request->validated('per_page') ?? 10);

        return TournamentResource::collection(
            $query->paginate($perPage)->withQueryString()
        );
    }

    public function show(Tournament $tournament): TournamentResource
    {
        return new TournamentResource($tournament->load('user', 'game', 'regions'));
    }

    public function store(StoreTournamentRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $tournament = $request->user()
            ->tournaments()
            ->create(Arr::except($validated, ['region_ids']));
        $tournament->regions()->sync($validated['region_ids'] ?? []);

        return (new TournamentResource($tournament->load('user', 'game', 'regions')))
            ->response()
            ->setStatusCode(201);
    }

    public function update(UpdateTournamentRequest $request, Tournament $tournament): TournamentResource
    {
        $validated = $request->validated();
        $tournament->update(Arr::except($validated, ['region_ids']));

        if (array_key_exists('region_ids', $validated)) {
            $tournament->regions()->sync($validated['region_ids']);
        }

        return new TournamentResource($tournament->load('user', 'game', 'regions'));
    }

    public function destroy(Tournament $tournament): Response
    {
        Gate::authorize('delete', $tournament);

        $tournament->delete();

        return response()->noContent();
    }
}
