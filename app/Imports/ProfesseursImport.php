<?php

namespace App\Imports;

use App\Models\User;
use App\Models\Professeur;
use App\Models\Matiere;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToCollection;

class ProfesseursImport implements ToCollection
{
    public function collection(Collection $rows)
    {
        $imported = 0;
        $skipped = 0;

        // 🔹 Détection automatique de la ligne d’en-tête
        $headerIndex = null;
        foreach ($rows as $i => $row) {
            $values = array_map('strtolower', $row->toArray());
            if (
                (in_array('nom', $values) || in_array('nom complet', $values) || in_array('name', $values))
                && in_array('email', $values)
                && (in_array('spécialité', $values) || in_array('specialite', $values) || in_array('matiere', $values))
            ) {
                $headerIndex = $i;
                break;
            }
        }

        if ($headerIndex === null) {
            throw new \Exception("Impossible de trouver les en-têtes NOM/EMAIL/SPÉCIALITÉ");
        }

        $headerRow = $rows[$headerIndex]->toArray();

        // 🔹 Détection des colonnes
        $colNomComplet = $this->findColumn($headerRow, ['nom complet','nom','name']);
        $colEmail      = $this->findColumn($headerRow, ['email','mail']);
        $colSpecialite = $this->findColumn($headerRow, ['spécialité','specialite','matiere']);
        $colTelephone  = $this->findColumn($headerRow, ['telephone','numéro','phone']);
        $colAdresse    = $this->findColumn($headerRow, ['adresse','address']);
        $colPassword   = $this->findColumn($headerRow, ['mot de passe','password']);

        Log::info("Colonnes détectées : NOM=$colNomComplet, EMAIL=$colEmail, SPÉCIALITÉ=$colSpecialite, TÉLÉPHONE=$colTelephone, ADRESSE=$colAdresse, PASSWORD=$colPassword");

        // 🔹 Parcours des lignes après l’en-tête
        foreach ($rows->skip($headerIndex + 1) as $row) {
            try {
                $nomComplet = trim($row[$colNomComplet] ?? '');
                $email      = trim($row[$colEmail] ?? '');
                $specialite = trim($row[$colSpecialite] ?? '');
                $telephone  = trim($row[$colTelephone] ?? '');
                $adresse    = trim($row[$colAdresse] ?? '');
                $password   = trim($row[$colPassword] ?? 'password123');

                if (empty($nomComplet) || empty($email)) {
                    continue;
                }

                if (User::where('email', $email)->exists()) {
                    $skipped++;
                    continue;
                }

                // Création du compte utilisateur
                $user = User::create([
                    'name'     => $nomComplet,
                    'email'    => $email,
                    'password' => Hash::make($password),
                    'role'     => 'professeur',
                ]);

                // Création du professeur
                $prof = Professeur::create([
                    'user_id'   => $user->id,
                    'specialite'=> $specialite,
                    'telephone' => $telephone,
                    'adresse'   => $adresse,
                ]);

                // Assigner les matières si elles existent déjà
                $matieres = explode(',', $specialite);
                foreach ($matieres as $matiereNom) {
                    $matiereNom = trim($matiereNom);
                    if (!empty($matiereNom)) {
                        $matiere = Matiere::where('nom', $matiereNom)->first();
                        if ($matiere) {
                            $prof->matieres()->attach($matiere->id);
                        }
                    }
                }

                $imported++;
            } catch (\Exception $e) {
                Log::error("Erreur import professeur : " . $e->getMessage());
            }
        }

        session()->flash('success', "$imported professeurs importés avec succès ! ($skipped ignorés car déjà existants)");
    }

    private function findColumn(array $headerRow, array $possibleNames)
    {
        foreach ($possibleNames as $name) {
            $index = array_search(strtoupper($name), array_map('strtoupper', $headerRow));
            if ($index !== false) {
                return $index;
            }
        }
        return null;
    }
}
