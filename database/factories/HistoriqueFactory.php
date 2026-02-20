<?php

namespace Database\Factories;

use App\Models\Demande;
use App\Models\User;
use App\Enums\StatutDemande;
use Illuminate\Database\Eloquent\Factories\Factory;

class HistoriqueFactory extends Factory
{
    public function definition(): array
    {
        return [
            'demande_id' => Demande::factory(),
            'ancien_statut' => null,
            'nouveau_statut' => StatutDemande::RECEVABLE,
            'commentaire' => fake()->sentence(),
            'user_id' => User::factory(),
        ];
    }
}
