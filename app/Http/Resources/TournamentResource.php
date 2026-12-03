<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TournamentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'prize_pool' => $this->prize_pool,
            'max_teams' => $this->max_teams,
            'registration_deadline' => $this->registration_deadline?->toDateString(),
            'starts_at' => $this->starts_at?->toDateString(),
            'is_online' => $this->is_online,
            'organizer' => $this->whenLoaded('user', fn (): string => $this->user->name),
            'game' => new GameResource($this->whenLoaded('game')),
            'regions' => RegionResource::collection($this->whenLoaded('regions')),
        ];
    }
}
