<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Etudiant;
use App\Models\Professeur;
use App\Models\Classe;
use App\Models\Filiere;
use App\Models\AnneeAcademique;
use App\Models\Matiere;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('Début du Seed...');

        // Année Académique
        $annee = AnneeAcademique::firstOrCreate([
            'libelle' => '2026-2027'
        ], ['active' => true]);

        // Filières
        $filieres = Filiere::factory(5)->create();

       $classes = collect();

        for ($i = 0; $i < 8; $i++) {
            $classes->push(
                Classe::factory()->create([
                    'annee_academique_id' => $annee->id,
                    'filiere_id' => $filieres->random()->id,
                ])
            );
        }


        $this->command->info(' Création des Professeurs...');
        $professeurs = User::factory(12)->create(['role' => 'professeur']);
        foreach ($professeurs as $user) {
            Professeur::create([
                'user_id' => $user->id,
                'specialite' => fake()->randomElement(['Développement Web', 'Base de Données', 'Réseaux', 'Intelligence Artificielle'])
            ]);
        }

        // Étudiants
        $this->command->info(' Création des Étudiants...');
        $etudiants = User::factory(60)->create(['role' => 'etudiant']);
        foreach ($etudiants as $user) {
            Etudiant::create([
                'user_id'              => $user->id,
                'classe_id'            => $classes->random()->id,
                'filiere_id'           => $filieres->random()->id,
                'annee_academique_id'  => $annee->id,
                'matricule'            => 'ETU-' . rand(10000, 99999),
            ]);
        }

        // Matières
        Matiere::factory(15)->create();

        $this->command->info(' Seed terminé avec succès !');
    }
}
