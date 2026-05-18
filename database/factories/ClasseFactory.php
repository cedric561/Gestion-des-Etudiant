<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ClasseFactory extends Factory
{
    public function definition()
    {
        return [
            'nom' => $this->faker->randomElement(['1A', '2A', '3A']) . ' ' . $this->faker->randomElement(['IDA', 'RT', 'GE']),
            'niveau' => $this->faker->randomElement(['BTS 1', 'BTS 2', 'Licence 1', 'Licence 2']),
        ];
    }
}
