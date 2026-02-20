<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Matiere;
use Illuminate\Database\Eloquent\Factories\Factory;

class NoteFactory extends Factory
{
    public function definition(): array
    {
        return [
            'etudiant_id' => User::factory(),
            'matiere_id' => Matiere::factory(),
            'valeur' => fake()->randomFloat(2, 0, 20),
        ];
    }
}
