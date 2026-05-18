<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class FiliereFactory extends Factory
{
    public function definition()
    {
        return [
            'nom' => $this->faker->randomElement([
                'Informatique et Développement d\'Applications',
                'Réseaux et Télécommunications',
                'Gestion des Entreprises',
                'Marketing et Communication',
                'Comptabilité et Finance',
                'Logistique et Transport'
            ]),
        ];
    }
}
