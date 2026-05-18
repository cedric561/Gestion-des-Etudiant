<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class MatiereFactory extends Factory
{
    public function definition()
    {
        return [
            'nom' => $this->faker->randomElement([
                'Développement Web', 'Base de Données', 'Algorithme',
                'Réseaux', 'Systèmes d\'Exploitation', 'Marketing',
                'Comptabilité', 'Intelligence Artificielle'
            ]),
            'coefficient' => $this->faker->numberBetween(2, 5),
        ];
    }
}
