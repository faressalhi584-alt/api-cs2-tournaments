<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class IndexTournamentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'game' => ['sometimes', 'string', 'exists:games,slug'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:50'],
        ];
    }

    public function messages(): array
    {
        return [
            'game.exists' => 'Le jeu sélectionné est invalide.',
            'per_page.min' => 'Le nombre par page doit être au moins 1.',
            'per_page.max' => 'Le nombre par page ne doit pas dépasser 50.',
        ];
    }
}
