<?php

namespace Database\Factories;

use App\Models\Etudiant;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Classe;

/**
 * @extends Factory<Etudiant>
 */
class EtudiantFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id'              => null, 
            'classe_id'            => Classe::inRandomOrder()->first()->id,
            'filiere_id'           => null,
            'annee_academique_id'  => null,
            'matricule'            => 'ETU-' . $this->faker->unique()->numberBetween(10000, 99999),
        ];
    }
}
