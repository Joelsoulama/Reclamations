<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Matiere;
use App\Enums\StatutDemande;
use Illuminate\Database\Eloquent\Factories\Factory;

class DemandeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'objet' => fake()->sentence(),
            'motif' => fake()->paragraph(),
            'justification' => fake()->paragraph(),
            'etudiant_id' => User::factory(),
            'matiere_id' => Matiere::factory(),
            'note_concernee' => fake()->randomFloat(2, 0, 20),
            'statut' => StatutDemande::RECEVABLE,
            'enseignant_id' => null,
        ];
    }

    public function enCours(): static
    {
        return $this->state(fn (array $attributes) => [
            'statut' => StatutDemande::EN_COURS,
        ]);
    }

    public function validee(): static
    {
        return $this->state(fn (array $attributes) => [
            'statut' => StatutDemande::VALIDEE,
        ]);
    }

    public function rejetee(): static
    {
        return $this->state(fn (array $attributes) => [
            'statut' => StatutDemande::REJETEE,
        ]);
    }
}
