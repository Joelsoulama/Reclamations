<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Matiere;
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
            'statut' => 'en_attente',
            'enseignant_id' => null,
        ];
    }

    public function recevable(): static
    {
        return $this->state(fn (array $attributes) => [
            'statut' => 'recevable',
        ]);
    }

    public function enCours(): static
    {
        return $this->state(fn (array $attributes) => [
            'statut' => 'en_cours',
        ]);
    }

    public function validee(): static
    {
        return $this->state(fn (array $attributes) => [
            'statut' => 'validee',
        ]);
    }

    public function rejetee(): static
    {
        return $this->state(fn (array $attributes) => [
            'statut' => 'rejetee',
        ]);
    }
}
