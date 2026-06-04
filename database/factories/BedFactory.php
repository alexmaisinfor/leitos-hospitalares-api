<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class BedFactory extends Factory
{
    public function definition(): array
    {
        return [
            'identifier' => fake()->unique()->bothify('LEITO-##'),
        ];
    }
}
