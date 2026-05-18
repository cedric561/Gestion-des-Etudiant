<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProfesseurFactory extends Factory
{
    public function definition()
    {
        return [
            'specialite' => $this->faker->randomElement([
                'Développement Web',
                'Base de Données',
                'Réseaux et Télécommunications',
                'Intelligence Artificielle',
                'Systèmes d\'Exploitation',
                'Marketing Digital',
                'Comptabilité',
                'Gestion des Projets',
                'Mathématiques',
                'Anglais'
            ]),
            'telephone' => $this->faker->phoneNumber(),
            'adresse'   => $this->faker->address(),
        ];
    }
}
