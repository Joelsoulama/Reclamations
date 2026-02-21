<?php

namespace Database\Factories;

use App\Models\Filiere;
use Illuminate\Database\Eloquent\Factories\Factory;

class MatiereFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nom' => fake()->words(3, true),
            'code' => strtoupper(fake()->unique()->bothify('???###')),
            'filiere_id' => Filiere::factory(),
        ];
    }
}
