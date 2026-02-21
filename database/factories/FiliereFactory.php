<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class FiliereFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nom' => fake()->randomElement(['Informatique', 'Gestion', 'Marketing', 'Finance']),
            'code' => strtoupper(fake()->unique()->lexify('???')),
        ];
    }
}
