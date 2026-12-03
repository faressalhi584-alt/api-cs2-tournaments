<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTournamentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('tournament')) ?? false;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:5000'],
            'game_id' => ['required', 'integer', 'exists:games,id'],
            'prize_pool' => ['required', 'numeric', 'min:0'],
            'max_teams' => ['required', 'integer', 'min:2', 'max:256'],
            'registration_deadline' => ['required', 'date', 'after_or_equal:today', 'before:starts_at'],
            'starts_at' => ['required', 'date', 'after:registration_deadline'],
            'is_online' => ['required', 'boolean'],
            'region_ids' => ['sometimes', 'array'],
            'region_ids.*' => ['integer', 'distinct', 'exists:regions,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'game_id.exists' => 'Le jeu sélectionné est invalide.',
            'prize_pool.min' => 'La cagnotte doit être positive ou nulle.',
            'max_teams.min' => 'Le tournoi doit accueillir au moins 2 équipes.',
            'max_teams.max' => 'Le tournoi ne peut pas dépasser 256 équipes.',
            'registration_deadline.before' => 'La date limite doit précéder le début du tournoi.',
            'starts_at.after' => 'Le tournoi doit commencer après la date limite d’inscription.',
            'region_ids.*.exists' => 'Une région sélectionnée est invalide.',
        ];
    }
}
