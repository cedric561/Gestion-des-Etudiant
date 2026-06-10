<?php

namespace App\Imports;

use App\Models\User;
use App\Models\Etudiant;
use App\Models\Classe;
use App\Models\AnneeAcademique;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToCollection;

class EtudiantsImport implements ToCollection
{
    public function collection(Collection $rows)
    {
        // 🔹 Récupérer ou créer une année académique active
        $anneeActive = AnneeAcademique::where('active', true)->first();
        if (!$anneeActive) {
            $anneeActive = AnneeAcademique::firstOrCreate(
                ['annee' => date('Y')],
                ['active' => true]
            );
        }

        $imported = 0;
        $skipped = 0;

        // 🔹 Détection automatique de la ligne d’en-tête
        $headerIndex = null;
        foreach ($rows as $i => $row) {
            $values = array_map('strtolower', $row->toArray());
            if (in_array('nom', $values) && in_array('email', $values) && in_array('classe', $values)) {
                $headerIndex = $i;
                break;
            }
        }

        if ($headerIndex === null) {
            throw new \Exception("Impossible de trouver les en-têtes NOM/EMAIL/CLASSE");
        }

        $headerRow = $rows[$headerIndex];
        $colNom = array_search('NOM', $headerRow->toArray());
        $colEmail = array_search('EMAIL', $headerRow->toArray());
        $colClasse = array_search('CLASSE', $headerRow->toArray());
        $colNumero = array_search('NUMERO', $headerRow->toArray());
        $colPassword = array_search('MOT DE PASSE', $headerRow->toArray());

        Log::info("Colonnes détectées : NOM=$colNom, EMAIL=$colEmail, CLASSE=$colClasse, NUMERO=$colNumero, PASSWORD=$colPassword");

        // 🔹 Parcours des lignes après l’en-tête
        foreach ($rows->skip($headerIndex + 1) as $row) {
            try {
                $nom       = trim($row[$colNom] ?? '');
                $email     = trim($row[$colEmail] ?? '');
                $classeNom = trim($row[$colClasse] ?? '');
                $numero    = trim($row[$colNumero] ?? '');
                $password  = trim($row[$colPassword] ?? 'password123');

                if (empty($nom) || empty($email) || empty($classeNom)) {
                    continue;
                }

                // Vérifier si l'email existe déjà
                if (User::where('email', $email)->exists()) {
                    $skipped++;
                    continue;
                }

                // Créer la classe si elle n'existe pas
                $classe = Classe::firstOrCreate(['nom' => $classeNom], [
                    'niveau' => 'BTS 1',
                    'filiere_id' => 1 // ⚠️ Mets une filière existante
                ]);

                // Création de l'utilisateur
                $user = User::create([
                    'name'     => $nom,
                    'email'    => $email,
                    'password' => Hash::make($password),
                    'role'     => 'etudiant',
                ]);

                // Création de l'étudiant
                Etudiant::create([
                    'user_id'             => $user->id,
                    'matricule'           => $this->generateMatricule($classe),
                    'classe_id'           => $classe->id,
                    'filiere_id'          => $classe->filiere_id ?? null,
                    'annee_academique_id' => $anneeActive->id,
                    'telephone'           => $numero,
                ]);

                $imported++;
            } catch (\Exception $e) {
                Log::error("Erreur import étudiant : " . $e->getMessage());
            }
        }

        session()->flash('success', "$imported étudiants importés avec succès ! ($skipped ignorés car déjà existants)");
    }

    private function generateMatricule($classe)
    {
        $classCode = strtoupper($classe->niveau ?? $classe->nom);
        $lastEtudiant = Etudiant::where('matricule', 'LIKE', '%-' . $classCode)
                                ->orderBy('matricule', 'desc')
                                ->first();

        if ($lastEtudiant) {
            $lastNumber = (int) substr($lastEtudiant->matricule, 0, strpos($lastEtudiant->matricule, '-'));
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 10000;
        }

        return $newNumber . '-' . $classCode;
    }
}
